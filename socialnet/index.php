<?php

session_start();

include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: signin.php");
}

$username = $_SESSION['username'];

$sql = "SELECT * FROM account WHERE username='$username'";

$result = mysqli_query($conn, $sql);

$user = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>

<h1>Home Page</h1>

<h3>Welcome</h3>

<p>
    Username:
    <?php echo $user['username']; ?>
</p>

<p>
    Fullname:
    <?php echo $user['fullname']; ?>
</p>
<hr>

<h3>Other Users</h3>

<?php

$sql2 = "SELECT * FROM account WHERE username != '$username'";

$result2 = mysqli_query($conn, $sql2);

while ($row = mysqli_fetch_assoc($result2)) {

?>

<p>
    <a href="profile.php?owner=<?php echo $row['username']; ?>">
        <?php echo $row['username']; ?>
    </a>
</p>

<?php
}
?>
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