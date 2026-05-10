<?php

include '../socialnet/config.php';

if (isset($_POST['create'])) {

    $username = $_POST['username'];
    $fullname = $_POST['fullname'];
    $password = $_POST['password'];

    $sql = "INSERT INTO account(username, fullname, password)
            VALUES('$username', '$fullname', '$password')";

    mysqli_query($conn, $sql);

    echo "New user created";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Create User</title>
</head>
<body>

<h1>Admin - Create User</h1>

<form method="POST">

    <input type="text" name="username" placeholder="Username">
    <br><br>

    <input type="text" name="fullname" placeholder="Fullname">
    <br><br>

    <input type="password" name="password" placeholder="Password">
    <br><br>

    <button type="submit" name="create">
        Create User
    </button>

</form>

</body>
</html>