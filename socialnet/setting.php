<?php

session_start();

include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: signin.php");
}

$username = $_SESSION['username'];

if (isset($_POST['save'])) {

    $description = $_POST['description'];

    $sql = "UPDATE account 
            SET description='$description'
            WHERE username='$username'";

    mysqli_query($conn, $sql);

    echo "Profile updated";
}

$sql = "SELECT * FROM account WHERE username='$username'";

$result = mysqli_query($conn, $sql);

$user = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Setting</title>
</head>
<body>

<h1>Setting Page</h1>

<form method="POST">

    <textarea name="description" rows="5" cols="40"><?php echo $user['description']; ?></textarea>

    <br><br>

    <button type="submit" name="save">
        Save
    </button>

</form>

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