<?php
session_start();
include '../config/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password']; // plain text

$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");

if(mysqli_num_rows($query) === 1){
    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;
    header("Location: ../index.php");
    exit;
} else {
    echo "<script>
        alert('Username atau Password salah');
        window.location='login.php';
    </script>";
}
?>
