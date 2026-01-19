<?php
// TEst script to emulate API call for admin
session_start();
$_SESSION['login'] = '1'; // Simulate admin session
$_GET['user_id'] = '';

ob_start();
include 'get_binary_tree_api.php';
$json = ob_get_clean();

echo "<h3>API Output Check</h3>";
echo "<textarea style='width:100%;height:300px'>$json</textarea>";

$data = json_decode($json, true);
if($data === null) {
    echo "<h4 style='color:red'>INVALID JSON!</h4>";
    echo "Error: " . json_last_error_msg();
} else {
    echo "<h4 style='color:green'>VALID JSON</h4>";
    echo "<pre>" . print_r($data, true) . "</pre>";
}
?>
