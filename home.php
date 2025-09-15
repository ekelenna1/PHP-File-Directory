<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$dir = sprintf("/srv/module2group/%s", $username);
$files = array_diff(scandir($dir), array('.', '..'));

// function mapping MIME types to file icon images
function getIcon($filePath){
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($filePath);

    //switch statement to return icon based on MIME type
    switch(true){
        case str_contains($mime, "image"):
            return "icons/image.png";
        case str_contains($mime, "text"):
            return "icons/text.png";
        case str_contains($mime, "pdf"):
            return "icons/pdf.png";
        case str_contains($mime, "spreadsheet"):
            return "icons/spreadsheet.png";
        default:
            return "icons/file.png";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home - <?php echo htmlentities($username); ?></title>
</head>
<body>
<h1>Welcome, <?php echo htmlentities($username); ?></h1>
<p><a href="logout.php">Log out</a></p>

<h2>Your Files</h2>
<ul>
<?php 

foreach($files as $f): 

    $full_path = $dir . '/' . $f; // a funciton to get the full path of the file
    $icon = getIcon($full_path); // get the icon based on MIME type
    $size_kb = round(filesize($full_path) / 1024, 2); // get file size in KB  --  googled

?>
    <li>
        <img src="<?php echo $icon; ?>" alt="icon" width="20" />
        <?php echo htmlentities($f); ?> (<?php echo $size_kb; ?> KB, modified: <?php echo $modified; ?>)
        [<a href="view.php?file=<?php echo urlencode($f); ?>">view</a>] 
        [<a href="delete.php?file=<?php echo urlencode($f); ?>">delete</a>]
    </li>
<?php endforeach; ?>
</ul>

<h2>Upload a New File</h2>
<form enctype="multipart/form-data" action="upload.php" method="POST">
    <input type="file" name="uploadedfile" required />
    <button type="submit">Upload</button>
</form>
</body>
</html>
