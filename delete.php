<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

$filename = $_GET['file'] ?? "";
// confirms the filename is valid
if(!preg_match('/^[\w_\.\-]+$/', $filename)){
    echo "Invalid filename";
    exit;
}

// constructs the full path to the file
$username = $_SESSION['username'];
$full_path = sprintf("/srv/module2group/%s/%s", $username, $filename);

if(file_exists($full_path)){
    unlink($full_path);
}
header("Location: home.php");
exit;
?>
