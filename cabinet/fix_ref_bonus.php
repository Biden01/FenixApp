<?php
die();
// fix_referral_bonus_6687.php
// Recalculate missing referral bonuses for rows where amount = 0 from id >= 6687

include "db_connect.php";

// ---- your original referral rate table ----
$bonus_rates = [0, 0.05, 0.10, 0.12, 0.20, 0.20, 0.20, 0, 0, 0, 0, 0];

/**
 * Tiny helper for querying with error handling
 */
function q($sql) {
    $res = mysql_query($sql);
    if (!$res) {
        die("SQL error: ".mysql_error()."\nIn: ".$sql."\n");
    }
    return $res;
}

// 1) Load all broken referral rows
$res = q("
    SELECT t.id, t.login_id AS sponsor_id, t.user_id AS buyer_id,
           t.line AS qv, t.amount, t.status AS plan_no,
           t.product, t.sent_time,
           u.status AS sponsor_status
    FROM m_transfer t
    JOIN users u ON u.id = t.login_id
    WHERE t.product = 'реферальный'
      AND t.amount = 0
      AND t.id >= 6687
    ORDER BY t.id
");

$rowsCount = mysql_num_rows($res);
echo "Found ".$rowsCount." referral rows with amount = 0 from id >= 6687\n";

if ($rowsCount == 0) {
    echo "Nothing to fix.\n";
    exit;
}

$totalFixed = 0;
$totalBonus = 0.0;

// 2) Fix each row
while ($row = mysql_fetch_assoc($res)) {
    $id            = (int)$row['id'];
    $sponsor_id    = (int)$row['sponsor_id'];
    $buyer_id      = (int)$row['buyer_id'];
    $qv            = (float)$row['qv'];
    $sponsorStatus = (int)$row['sponsor_status'];

    // skip if QV = 0 for some reason
    if ($qv <= 0) {
        echo "Row ".$id.": QV is 0, skipping.\n";
        continue;
    }

    // get rate based on sponsor status
    $rate = isset($bonus_rates[$sponsorStatus]) ? (float)$bonus_rates[$sponsorStatus] : 0.0;

    // if rate 0 => still 0 bonus (e.g., sponsor not qualified), nothing to fix logically
    if ($rate <= 0) {
        echo "Row ".$id.": sponsor ".$sponsor_id." status ".$sponsorStatus." has rate 0, skipping.\n";
        continue;
    }

    $newAmount = $qv * $rate;
    $newAmount = round($newAmount, 2);

    echo "Row ".$id.": sponsor=".$sponsor_id.", buyer=".$buyer_id.", QV=".$qv.", status=".$sponsorStatus.", rate=".$rate.", bonus=".$newAmount."\n";

    // 2a) update m_transfer.amount
    q("
        UPDATE m_transfer
        SET amount = ".$newAmount."
        WHERE id = ".$id."
    ");

    // 2b) update sponsor balances
    // full referral amount goes to ref_bon
    // 90% to totalbonus, 10% to deposit (as per your old logic)
    $bonusToTotal   = $newAmount * 0.9;
    $bonusToDeposit = $newAmount * 0.1;

    q("
        UPDATE users
        SET ref_bon = ref_bon + ".$newAmount.",
            totalbonus = totalbonus + ".$bonusToTotal.",
            deposit    = deposit + ".$bonusToDeposit."
        WHERE id = ".$sponsor_id."
        LIMIT 1
    ");

    $totalFixed++;
    $totalBonus += $newAmount;
}

echo "Fixed ".$totalFixed." rows. Total referral bonus added: ".$totalBonus."\n";
?>
