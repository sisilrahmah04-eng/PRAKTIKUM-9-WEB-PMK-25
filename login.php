<?php
session_start();
include 'config.php';

$username = $_POST['username'];
$password = $_POST['password'];
$login_role = $_POST['login_role'] ?? 'user';

$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    if (($user['role'] ?? 'user') !== $login_role) {
        $expected = (($user['role'] ?? 'user') === 'dokter') ? 'Dokter' : 'Pasien';
        header("Location: index.php?error=" . urlencode("Akun Anda terdaftar sebagai {$expected}. Silakan login di tab yang sesuai."));
        exit();
    }
    
    $_SESSION['username'] = $username;
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'] ?? 'user';
    header("Location: Beranda.php");
    exit();
} else {
    header("Location: index.php?error=" . urlencode("Username atau password salah!"));
    exit();
}
?>
