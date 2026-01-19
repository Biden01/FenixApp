<?php
session_start();
require_once('db_connect.php');

echo "<h3>Debug Info</h3>";
echo "Current Session Login: " . (isset($_SESSION['login']) ? $_SESSION['login'] : 'Not Set') . "<br>";

// 1. Check User 1
$sql = "SELECT * FROM users WHERE id = 1 OR login = '1' OR login = 'admin' LIMIT 5";
$res = mysql_query($sql);
echo "<h4>Users (Check for ID 1/Admin):</h4>";
if ($res) {
    while ($row = mysql_fetch_assoc($res)) {
        echo "<pre>" . print_r($row, true) . "</pre>";
    }
} else {
    echo "Query failed: " . mysql_error();
}

// 2. Check Binary Tree Table Structure and Content
echo "<h4>Binary Tree Table First 10 Rows:</h4>";
$sql = "SELECT * FROM binary_tree LIMIT 10";
$res = mysql_query($sql);
if ($res) {
    if (mysql_num_rows($res) == 0) echo "<b>Table binary_tree is EMPTY!</b><br>";
    while ($row = mysql_fetch_assoc($res)) {
        echo "<pre>" . print_r($row, true) . "</pre>";
    }
} else {
    echo "Query failed (Table might not exist?): " . mysql_error();
}

// 3. User Rank Progress
echo "<h4>User Rank Progress (First 5):</h4>";
$sql = "SELECT * FROM user_rank_progress LIMIT 5";
$res = mysql_query($sql);
if ($res) {
    while ($row = mysql_fetch_assoc($res)) {
        echo "<pre>" . print_r($row, true) . "</pre>";
    }
}
?>
