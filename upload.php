<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

$filename = basename($_FILES['uploadedfile']['name']);
if(!preg_match('/^[\w_\.\-]+$/', $filename)){
    echo "Invalid filename";
    exit;
}

$username = $_SESSION['username'];
$full_path = sprintf("/srv/module2group/%s/%s", $username, $filename);

if(move_uploaded_file($_FILES['uploadedfile']['tmp_name'], $full_path)){
    header("Location: home.php");
    exit;
}else{
    echo "Upload failed.";
}
?>
