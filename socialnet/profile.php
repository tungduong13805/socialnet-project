<?php

session_start();

include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: signin.php");
}

$owner = $_SESSION['username'];

if (isset($_GET['owner'])) {
    $owner = $_GET['owner'];
}

$sql = "SELECT * FROM account WHERE username='$owner'";

$result = mysqli_query($conn, $sql);

$user = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
</head>
<body>

<h1>Profile Page</h1>

<p>
    Owner:
    <?php echo $user['username']; ?>
</p>

<p>
    Fullname:
    <?php echo $user['fullname']; ?>
</p>

<p>
    Description:
    <?php echo $user['description']; ?>
</p>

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