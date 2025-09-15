<?php
session_start();

// If already logged in, redirect to home
if(isset($_SESSION['username'])){
    header("Location: home.php");
    exit;
}

$error = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $username = trim($_POST['username']);

    // Validate username exists in users.txt
    $users = file("/srv/module2group/users.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if(in_array($username, $users)){
        $_SESSION['username'] = $username;
        header("Location: home.php");
        exit;
    } else {
        $error = "Invalid username.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
<h1>File Sharing Site</h1>
<form method="POST">
    <label for="username">Username:</label>
    <input type="text" name="username" id="username" required />
    <button type="submit">Log In</button>
</form>
<p style="color:red;"><?php echo htmlentities($error); ?></p>
</body>
</html>
