<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit();
}

include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];
$role     = $_POST['role'];

if ($username && $password && $role) {
  $insert = mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')");

  if ($insert) {
    header("Location: admin.php");
  } else {
    echo "Gagal menambah akun.";
  }
} else {
  echo "Data tidak lengkap.";
}
?>
