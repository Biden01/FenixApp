<?php
session_start();
require_once('db_connect.php');
require_once('binary_helpers.php');
include('header.php');

// ID search in tree
if (isset($_GET['uid'])) $u_id = intval($_GET['uid']); else $u_id = 0;
if (isset($_POST['sub_search'])) {
    $u_id = intval($_POST['user_id']);
    $flag_s = false;
    $master = ''.$u_id;
	$res_s = mysql_query("SELECT user_id FROM binary_tree WHERE user_id=".$u_id);
	if (mysql_num_rows($res_s) > 0) {
		$s_id   = mysql_result($res_s,0);
		while (!$flag_s && $s_id <> 0) {
			$res_l = mysql_query("SELECT parent_id FROM binary_tree WHERE user_id=".$s_id);
			if (mysql_num_rows($res_l) > 0) {
				$s_id = intval(mysql_result($res_l, 0));
			}
			else break;
			if ($s_id == $row['id']) $flag_s = true;
		}
	}
    if (!$flag_s) $u_id = 0;
}

function get_user_stats($userId) {
    $user_id = intval($userId);
	$left_all = $right_all = 0;
	$left_ref = $right_ref = 0;
	$left_count_ref = $right_count_ref = 0;
    $resProg = mysql_query("
		SELECT left_total_qv, right_total_qv,
			   left_inv_total_qv, right_inv_total_qv,
			   left_ref_count, right_ref_count
		FROM user_rank_progress
		WHERE user_id=".$userId." LIMIT 1
	");

	if ($resProg && mysql_num_rows($resProg) > 0) {
		$rp = mysql_fetch_assoc($resProg);
		$left_all      = (float)$rp['left_total_qv'];
		$right_all     = (float)$rp['right_total_qv'];
		$left_ref   = (float)$rp['left_inv_total_qv'];
		$right_ref  = (float)$rp['right_inv_total_qv'];
		$left_count_ref  = (int)$rp['left_ref_count'];
		$right_count_ref = (int)$rp['right_ref_count'];
	}

	return [
		'left_total'       => $left_all,
		'right_total'      => $right_all,
		'left_ref_vol'     => $left_ref,
		'right_ref_vol'    => $right_ref,
		'left_ref_count'   => $left_count_ref,
		'right_ref_count'  => $right_count_ref,
	];
}

// Рекурсивная функция для отображения узлов дерева
function renderTreeNode($user, $depth = 0, $maxDepth = 6) {
    global $types, $rangs, $statuses, $qu;

    if ($depth >= $maxDepth) {
        return;
    }

    $userStats = get_user_stats($user['id']);
    $leftAll = $userStats['left_total'];
    $rightAll = $userStats['right_total'];
    $leftRefAll = $userStats['left_ref_vol'];
    $rightRefAll = $userStats['right_ref_vol'];
    $leftCntAll = $userStats['left_ref_count'];
    $rightCntAll = $userStats['right_ref_count'];

    $avatar = is_file('assets/images/avatars/'.$user['id'].'.png')
        ? 'assets/images/avatars/'.$user['id'].'.png'
        : 'assets/images/users/userbot.png';

    echo '<li>
        <div class="user">
            <a href="linear_structure.php?uid='.$user['login'].'"><img src="'.$avatar.'" class="img-responsive" /></a>
            <div class="d-flex justify-content-between mb-2"><span class="badge bg-info">левая</span><span class="badge bg-info">правая</span></div>
            <div class="d-flex justify-content-between"><span class="badge bg-warning">'.$leftAll.' QV</span><span class="badge bg-warning">'.$rightAll.' QV</span></div>
            <div class="d-flex justify-content-between mt-2"><span class="badge bg-success">'.$leftRefAll.'</span><span class="badge bg-success">'.$rightRefAll.'</span></div>
            <div class="d-flex justify-content-between mt-2"><span class="badge bg-info">'.$leftCntAll.'</span><span class="badge bg-info">'.$rightCntAll.'</span></div>
            <div class="name"><a href="linear_structure.php?uid='.$user['login'].'">#'.$user['login'].'</a></div>
            <div class="name">'.$user['fio'].'</div>
            <div class="role"><span class="badge bg-warning">'.$types[$user['type']].'</span></div>
            <div class="role"><span class="badge bg-primary">'.$rangs[$user['rang']].'</span></div>
            <div class="role"><span class="badge bg-success">'.$statuses[$user['status']].'</span></div>
            <a class="manager" href="#">'.$statuses[$user['status2']].'/'.$qu[$user['status2']].' QV</a>
        </div>';

    // Получаем детей текущего узла
    $resChildren = mysql_query("
        SELECT u.*, m.leg
        FROM binary_tree as m
        JOIN users u ON u.id = m.user_id
        WHERE m.parent_id = ".$user['id']."
        ORDER BY m.leg ASC, u.id ASC
    ");

    if ($resChildren && mysql_num_rows($resChildren) > 0) {
        echo '<ul>';
        while ($childUser = mysql_fetch_array($resChildren)) {
            renderTreeNode($childUser, $depth + 1, $maxDepth);
        }
        echo '</ul>';
    }

    echo '</li>';
}
?>
<style>
/* Converted from SCSS to CSS */
.org-chart {
    display: flex;
    justify-content: center;
    overflow: auto;
}

.org-chart ul {
    padding-top: 20px;
    position: relative;
    transition: all 0.5s;
    display: flex;
    padding-left: 0; /* Bootstrap reset */
}

.org-chart ul ul::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50%;
    border-left: 1px solid #ccc;
    width: 0;
}

.org-chart li {
    float: left;
    text-align: center;
    list-style-type: none;
    position: relative;
    padding: 20px 10px;
    transition: all 0.5s;
}

.org-chart li::before, .org-chart li::after {
    content: '';
    position: absolute;
    top: 0;
    right: 50%;
    border-top: 1px solid #ccc;
    width: 50%;
    height: 20px;
}

.org-chart li::after {
    right: auto;
    left: 50%;
    border-left: 1px solid #ccc;
}

.org-chart li:only-child::after, .org-chart li:only-child::before {
    display: none;
}

.org-chart li:only-child {
    padding-top: 0;
}

.org-chart li:first-child::before, .org-chart li:last-child::after {
    border: 0 none;
}

.org-chart li:last-child::before {
    border-right: 1px solid #ccc;
    border-radius: 0 5px 0 0;
}

.org-chart li:first-child::after {
    border-radius: 5px 0 0 0;
}

.org-chart li .user {
    text-decoration: none;
    color: #666;
    display: inline-block;
    padding: 15px 8px;
    transition: all 0.5s;
    background: #fff;
    min-width: 160px;
    border-radius: 6px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
}

.org-chart li .user:hover,
.org-chart li .user:hover + ul li .user {
    background: #e6f2ff;
    color: #002A50;
    transition: all 0.15s;
    transform: translateY(-5px);
    box-shadow: inset 0 0 0 3px #8fbce6, 0 3px 6px rgba(0, 0, 0, 0.16), 0 3px 6px rgba(0, 0, 0, 0.23);
}

.org-chart li .user:hover img {
    box-shadow: 0 0 0 5px #5fa4e6;
}

.org-chart li .user:hover + ul li::after,
.org-chart li .user:hover + ul li::before,
.org-chart li .user:hover + ul::before,
.org-chart li .user:hover + ul ul::before {
    border-color: #94a0b4;
}

.org-chart li .user > div, .org-chart li .user > a {
    font-size: 12px;
}

.org-chart li .user img {
    margin: 0 auto;
    max-width: 50px;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    box-shadow: 0 0 0 4px #aaa;
}

.org-chart li .user .name {
    font-size: 13px;
    margin: 10px 0 0;
    font-weight: 300;
}

.org-chart li .user .role {
    font-weight: 600;
    margin-bottom: 10px;
    margin-top: 5px;
}

.org-chart li .user .manager {
    font-size: 12px;
    color: #b21e04;
}
</style>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row mb-3">
                <div class="col-12">
                    <h4 class="mb-0">Бинарное дерево</h4>
                    <p class="text-muted fs-12 mb-0">Структура вашей команды</p>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <div class="pg-orgchart">
                                <div class="row text-center mb-3">
                                    <form method="post" action="linear_structure.php">
                                        <input type="text" name="user_id" placeholder="Введите ID">
                                        <input type="submit" name="sub_search" class="btn btn-warning" value="Поиск">
                                    </form>
                                </div>
                                <div class="org-chart" style="overflow: auto;">
                                    <ul>
                                    <?php
                                    if ($u_id > 0) {
                                        $masterLogin = ''.$u_id;
                                        $nodeUser = mysql_fetch_array(mysql_query("SELECT * FROM users WHERE login='".$masterLogin."'"));
                                    } else {
                                        $masterLogin = $_SESSION['login'];
                                        $nodeUser = $row;
                                    }

                                    if ($nodeUser && $nodeUser['status'] > 0) {
                                        // Используем рекурсивную функцию для отображения дерева
                                        renderTreeNode($nodeUser, 0, 4); // 4 уровня глубины (можно изменить: 3, 4, 5)
                                    }
                                    ?>
                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
include('footer.php');
?>
