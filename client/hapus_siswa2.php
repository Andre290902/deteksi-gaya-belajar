<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

if (isset($_GET['user_id'])) {
  $user_id = intval($_GET['user_id']);

  // Cek apakah data siswa ada
  $check = mysqli_query($conn, "SELECT * FROM siswa WHERE user_id = $user_id");
  if (mysqli_num_rows($check) > 0) {

    // Hapus data di tabel jawaban_siswa
    mysqli_query($conn, "DELETE FROM jawaban_siswa WHERE user_id = $user_id");

    // Hapus data di tabel perhitungan_nb
    mysqli_query($conn, "DELETE FROM perhitungan_nb WHERE user_id = $user_id");

    // Hapus data di tabel user (akun login-nya)
    mysqli_query($conn, "DELETE FROM user WHERE user_id = $user_id");

    // Hapus data di tabel siswa
    $deleteSiswa = mysqli_query($conn, "DELETE FROM siswa WHERE user_id = $user_id");

    if ($deleteSiswa) {
      header("Location: kelola_siswa2.php?message=hapus_sukses");
      exit;
    } else {
      header("Location: kelola_siswa2.php?message=hapus_gagal");
      exit;
    }

  } else {
    header("Location: kelola_siswa2.php?message=tidak_ditemukan");
    exit;
  }

} else {
  header("Location: kelola_siswa2.php?message=invalid_request");
  exit;
}
?>
