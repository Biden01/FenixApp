<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('db_connect.php');
session_start();

echo "<h1>Debug Info</h1>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Session Status: " . session_status() . "<br>";
echo "Session ID: " . session_id() . "<br>";
echo "Session Login: " . (isset($_SESSION['login']) ? $_SESSION['login'] : "NOT SET") . "<br>";

if ($con) {
    echo "DB Connection: OK<br>";
    $db_selected = mysql_select_db($db_name, $con);
    if ($db_selected) {
        echo "DB Selection: OK ($db_name)<br>";
        $q = mysql_query("SELECT COUNT(*) FROM users");
        if ($q) {
            echo "Query Test: OK (Count: " . mysql_result($q, 0) . ")<br>";
        } else {
            echo "Query Test: FAILED (" . mysql_error() . ")<br>";
        }
    } else {
        echo "DB Selection: FAILED (" . mysql_error() . ")<br>";
    }
} else {
    echo "DB Connection: FAILED<br>";
}

echo "<h2>Session Save Path</h2>";
echo "Current save path: " . ini_get('session.save_path') . "<br>";
if (is_writable(ini_get('session.save_path'))) {
    echo "Save path is WRITABLE<br>";
} else {
    echo "Save path is NOT WRITABLE<br>";
}

echo "<h2>Environment Variables</h2>";
echo "DB_HOST: " . getenv('DB_HOST') . "<br>";
echo "DB_NAME: " . getenv('DB_NAME') . "<br>";
?>
