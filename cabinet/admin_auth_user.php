<?php
session_start();
require_once('db_connect.php');

// Security Check: Only Admin (ID 1) can use this
if (!isset($_SESSION['login']) || $_SESSION['login'] != '1') {
    header('Location: index.php');
    die('Access Denied');
}

if (isset($_GET['uid'])) {
    $uid = mysql_escape_string($_GET['uid']);
    
    // Validate target user exists
    $res = mysql_query("SELECT * FROM users WHERE login = '$uid' LIMIT 1");
    if (mysql_num_rows($res) > 0) {
        $user = mysql_fetch_array($res);
        
        // Log the action (optional security audit)
        // Set session to target user
        $_SESSION['login'] = $user['login'];
        $_SESSION['user_id'] = $user['id']; // Ensure ID is also set if used elsewhere
        
        // Redirect to dashboard
        header('Location: index.php');
        die();
    } else {
        die('User not found');
    }
} else {
    die('No UID provided');
}
?>
