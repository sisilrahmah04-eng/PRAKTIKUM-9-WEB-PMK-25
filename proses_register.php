<?php
include 'config.php';

$username = htmlspecialchars($_POST['username']);
$password = $_POST['password'];
$confirm  = $_POST['confirm_password'] ?? '';
$role     = $_POST['role'] ?? 'user';

// Validasi role
if (!in_array($role, ['user', 'dokter'])) {
    $role = 'user';
}

// Validasi konfirmasi password
if ($confirm !== '' && $password !== $confirm) {
    header("Location: register.php?error=Password tidak cocok!");
    exit;
}

$hashed = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
$stmt->execute([$username, $hashed, $role]);

header("Location: index.php?success=1");
?>
