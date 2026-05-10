<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: signin.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>About</title>
</head>
<body>

<h1>About Page</h1>

<p>Student Name: Ha Pham Tung Duong</p>

<p>Student Number: 1695005</p>

<hr>

<h3>Menu</h3>

<a href="index.php">Home</a>
<br>

<a href="profile.php">Profile</a>
<br>

<a href="setting.php">Setting</a>
<br>

<a href="about.php">About</a>
<br>

<a href="signout.php">Sign Out</a>

</body>
</html>