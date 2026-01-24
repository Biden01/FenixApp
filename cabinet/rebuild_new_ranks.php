<?php
// rebuild_ranks_official.php
// Uses binary_tree.leg = 1/2 and sums ALL m_transfer.line (no filtering)

include("db_connect.php");
date_default_timezone_set('Asia/Almaty');
set_time_limit(0);
ini_set('memory_limit', '1024M');

$milestoneNew    = [0, 900, 1000, 3000, 10500, 25000, 60000, 90000, 250000, 900000, 3000000, 8000000, 24000000];
$milestoneNewRef = [0,   0,  100,  200,   400,   800,  1000,  2000,   4000,    8000,   16000,   32000,   64000];

$NOW = date('Y-m-d H:i:s');

// ---------------------------
// 0) Quick sanity checks
// ---------------------------
$btCnt = intval(mysql_result(mysql_query("SELECT COUNT(*) FROM binary_tree"), 0));
$mtSum = mysql_result(mysql_query("SELECT IFNULL(SUM(line),0) FROM m_transfer"), 0);

echo "binary_tree rows: ".$btCnt."\n";
echo "m_transfer SUM(line): ".$mtSum."\n";

if ($btCnt <= 0) die("ERROR: binary_tree is empty.\n");
if (floatval($mtSum) <= 0) die("ERROR: m_transfer has no volume (SUM(line)=0).\n");

// ---------------------------
// 1) Load users sponsor map (direct invitees)
// ---------------------------
$directInv = []; // sponsor_id => [invitee_id,...]
$res = mysql_query("SELECT id, sponsor FROM users WHERE id > 0");
if (!$res) die("SQL users read error: ".mysql_error()."\n");

while ($r = mysql_fetch_assoc($res)) {
    $uid = intval($r['id']);
    $sid = intval($r['sponsor']);
    if ($sid > 0) {
        if (!isset($directInv[$sid])) $directInv[$sid] = [];
        $directInv[$sid][] = $uid;
    }
}
echo "Loaded direct invite map.\n";

// ---------------------------
// 2) Load binary_tree adjacency + parent pointers
// ---------------------------
$children = []; // parent_id => array of [child_id, leg]
$parent   = []; // child_id => [parent_id, leg]

$res = mysql_query("SELECT user_id, parent_id, leg FROM binary_tree");
if (!$res) die("SQL binary_tree read error: ".mysql_error()."\n");

while ($r = mysql_fetch_assoc($res)) {
    $u = intval($r['user_id']);
    $p = intval($r['parent_id']);
    $l = intval($r['leg']); // 1=left, 2=right

    $parent[$u] = [$p, $l];

    if (!isset($children[$p])) $children[$p] = [];
    $children[$p][] = [$u, $l];
}
echo "Loaded tree: nodes=".count($parent)."\n";

// ---------------------------
// 3) Preload self QV from m_transfer (ALL records, no filter)
// ---------------------------
$selfQv = []; // user_id => sum(line)
$res = mysql_query("SELECT user_id, IFNULL(SUM(line),0) AS qv FROM m_transfer GROUP BY user_id");
if (!$res) die("SQL m_transfer preload error: ".mysql_error()."\n");

while ($r = mysql_fetch_assoc($res)) {
    $uid = intval($r['user_id']);
    $selfQv[$uid] = floatval($r['qv']);
}
echo "Loaded selfQv: ".count($selfQv)."\n";

// ---------------------------
// Helpers
// ---------------------------
function getTopLegUnderSponsor($sponsorId, $nodeId, $parent) {
    // Walk up parent pointers until we reach sponsorId, return that connecting leg (1/2)
    $cur = $nodeId;

    $guard = 0;
    while (isset($parent[$cur])) {
        $guard++;
        if ($guard > 200000) return 0; // safety against cycles

        $p = intval($parent[$cur][0]);
        $l = intval($parent[$cur][1]);

        if ($p === $sponsorId) return $l;
        if ($p === 0 || $p === $cur) return 0;

        $cur = $p;
    }
    return 0;
}

// ---------------------------
// 4) Build traversal order from root (id=1) and compute subtree totals
// ---------------------------
$root = 1;
$order = [];
$stack = [$root];

$seen = [];
while (!empty($stack)) {
    $n = array_pop($stack);
    if (isset($seen[$n])) continue;
    $seen[$n] = 1;

    $order[] = $n;
    if (isset($children[$n])) {
        foreach ($children[$n] as $ch) {
            $stack[] = intval($ch[0]);
        }
    }
}

// postorder
$subtreeTotal = [];
for ($i = count($order)-1; $i >= 0; $i--) {
    $n = $order[$i];
    $tot = isset($selfQv[$n]) ? floatval($selfQv[$n]) : 0.0;

    if (isset($children[$n])) {
        foreach ($children[$n] as $ch) {
            $cid = intval($ch[0]);
            $tot += isset($subtreeTotal[$cid]) ? floatval($subtreeTotal[$cid]) : 0.0;
        }
    }
    $subtreeTotal[$n] = $tot;
}
echo "Computed subtree totals. root_total=".$subtreeTotal[$root]."\n";

// ---------------------------
// 5) Rebuild ranks + write user_rank_progress and users
// ---------------------------
mysql_query("TRUNCATE TABLE user_rank_progress");
echo "TRUNCATE user_rank_progress: ".mysql_error()."\n";

$updated = 0;
foreach ($parent as $uid => $_p) {
    $uid = intval($uid);

    // leg totals from children
    $leftTotal = 0.0;
    $rightTotal = 0.0;

    if (isset($children[$uid])) {
        foreach ($children[$uid] as $ch) {
            $cid = intval($ch[0]);
            $leg = intval($ch[1]);
            $v = isset($subtreeTotal[$cid]) ? floatval($subtreeTotal[$cid]) : 0.0;

            if ($leg === 1) $leftTotal += $v;
            if ($leg === 2) $rightTotal += $v;
        }
    }

    // direct invite volumes per leg (cumulative, all time)
    $leftRefQv = 0.0;
    $rightRefQv = 0.0;

    if (isset($directInv[$uid])) {
        foreach ($directInv[$uid] as $invId) {
            $invId = intval($invId);
            $invLeg = getTopLegUnderSponsor($uid, $invId, $parent); // 1/2

            //$invVol = isset($subtreeTotal[$invId]) ? floatval($subtreeTotal[$invId]) : 0.0;
			$invVol = isset($selfQv[$invId]) ? $selfQv[$invId] : 0;
            if ($invLeg === 1) $leftRefQv += $invVol;
            if ($invLeg === 2) $rightRefQv += $invVol;
        }
    }

    // compute rank
    $rank = 0;
    for ($r = 1; $r < count($milestoneNew); $r++) {
        if (
            $leftTotal  >= $milestoneNew[$r] &&
            $rightTotal >= $milestoneNew[$r] &&
            $leftRefQv  >= $milestoneNewRef[$r] &&
            $rightRefQv >= $milestoneNewRef[$r]
        ) {
            $rank = $r;
        }
    }

    // write progress row
    $sql = "
      INSERT INTO user_rank_progress
      (user_id, current_rank, rank_time,
       left_total_qv, right_total_qv,
       left_ref_qv, right_ref_qv,
       left_inv_total_qv, right_inv_total_qv,
       left_ref_count, right_ref_count)
      VALUES
      (".$uid.", ".$rank.", '".$NOW."',
       ".sprintf('%.2f',$leftTotal).", ".sprintf('%.2f',$rightTotal).",
       ".sprintf('%.2f',$leftRefQv).", ".sprintf('%.2f',$rightRefQv).",
       ".sprintf('%.2f',$leftRefQv).", ".sprintf('%.2f',$rightRefQv).",
       0, 0
      )
    ";
    mysql_query($sql);
    if (mysql_error()) die("Insert user_rank_progress error: ".mysql_error()."\nSQL=".$sql."\n");

    // write users
    mysql_query("UPDATE users SET rang=".$rank.", rang_time='".$NOW."' WHERE id=".$uid);
    if (mysql_error()) die("Update users.rang error: ".mysql_error()."\n");

    $updated++;
    if ($updated % 500 == 0) echo "updated ".$updated."\n";
}

echo "DONE. Updated ".$updated." users.\n";

// quick distribution
$res = mysql_query("SELECT current_rank, COUNT(*) c FROM user_rank_progress GROUP BY current_rank ORDER BY current_rank");
while($r = mysql_fetch_assoc($res)){
    echo "rank ".$r['current_rank']." => ".$r['c']."\n";
}

?>