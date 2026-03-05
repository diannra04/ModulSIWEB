<?php 
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

if($username == "admin" && $password == "password123"){
    $_SESSION['username'] = $username;
    $_SESSION['status'] = "login";
    header("location:index.php");
} else {
    header("location:index.php?pesan=gagal");
}
?>
