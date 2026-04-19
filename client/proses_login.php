<?php
session_start();
include 'koneksi.php'; // Pastikan file koneksi database ini benar

$username = $_POST['username'];
$password = $_POST['password'];
$role     = strtolower($_POST['role']); // lowercase supaya konsisten

// Cek apakah username ada
$stmt = $conn->prepare("SELECT * FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error'] = "Username tidak ditemukan";
    header("Location: login.php");
    exit;
}

$data = $result->fetch_assoc();

// Cek apakah role cocok
if (strtolower($data['role']) !== $role) {
    $_SESSION['error'] = "Role tidak cocok dengan akun ini";
    header("Location: login.php");
    exit;
}

// Cek password
if (!password_verify($password, $data['password'])) {
    $_SESSION['error'] = "Password salah";
    header("Location: login.php");
    exit;
}

// Jika lolos semua, simpan ke session
$_SESSION['id_user'] = $data['id_user']; // <-- Penting untuk akses halaman lain
$_SESSION['username'] = $data['username'];
$_SESSION['role'] = $data['role'];

// Redirect sesuai role
switch ($role) {
    case 'admin':
        header("Location: akses_admin.php");
        break;
    case 'guru':
        header("Location: akses_guru.php");
        break;
    case 'siswa':
        header("Location: index.php"); // atau isi_identitas.php kalau perlu isi dulu
        break;
    default:
        $_SESSION['error'] = "Role tidak dikenali";
        header("Location: login.php");
}
exit;
