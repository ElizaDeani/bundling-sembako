<?php

session_start();

include '../config/database.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

$user = mysqli_fetch_assoc($query);

if ($user) {

    if (password_verify($password, $user['password'])) {

        $_SESSION['login'] = true;
        $_SESSION['username'] = $user['username'];

        header("Location: ../dashboard/index.php");
        exit;

    } else {

        echo "Password salah!";

    }

} else {

    echo "User tidak ditemukan!";

}
?>