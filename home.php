<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$dir = sprintf("/srv/module2group/%s", $username);
$files = array_diff(scandir($dir), array('.', '..'));
?>
<!DOCTYPE html>
<html>
<head><title>Home - <?php echo htmlentities($username); ?></title></head>
<body>
<h1>Welcome, <?php echo htmlentities($username); ?></h1>
<p><a href="logout.php">Log out</a></p>

<h2>Your Files</h2>
<ul>
<?php foreach($files as $f): ?>
    <li>
        <?php echo htmlentities($f); ?> 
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
