<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

$filename = $_GET['file'] ?? "";
if(!preg_match('/^[\w_\.\-]+$/', $filename)){
    echo "Invalid filename";
    exit;
}

$username = $_SESSION['username'];
$full_path = sprintf("/srv/module2group/%s/%s", $username, $filename);

if(!file_exists($full_path)){
    echo "File does not exist.";
    exit;
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($full_path);

header("Content-Type: ".$mime);
header('Content-Disposition: inline; filename="'.basename($filename).'";');
readfile($full_path);
?>
