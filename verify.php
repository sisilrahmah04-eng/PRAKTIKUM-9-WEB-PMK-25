<?php
include 'config.php';

echo "=== VERIFIKASI SISTEM GIAT TBC ===\n";

// 1. Cek tabel users dan kolom role
try {
    $stmt = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
    $hasRole = $stmt->rowCount() > 0;
    echo "1. Cek kolom 'role' di tabel 'users': " . ($hasRole ? "OK" : "ERROR (Tidak ditemukan)") . "\n";
} catch (Exception $e) {
    echo "1. Cek kolom 'role': ERROR (" . $e->getMessage() . ")\n";
}

// 2. Cek tabel pendaftaran_pasien
try {
    $stmt = $conn->query("SELECT 1 FROM pendaftaran_pasien LIMIT 1");
    echo "2. Cek tabel 'pendaftaran_pasien': OK\n";
} catch (Exception $e) {
    echo "2. Cek tabel 'pendaftaran_pasien': ERROR (" . $e->getMessage() . ")\n";
}

// 3. Cek jumlah dokter yang terdaftar
try {
    $stmt = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'dokter'");
    $count = $stmt->fetchColumn();
    echo "3. Jumlah dokter terdaftar: " . $count . " (Harus >= 4)\n";
} catch (Exception $e) {
    echo "3. Cek dokter terdaftar: ERROR (" . $e->getMessage() . ")\n";
}

// 4. Cek akun demo
$demoAccounts = ['dokter_rian', 'dokter_tanzila', 'dokter_renata', 'dokter_intan', 'kader_tbc'];
foreach ($demoAccounts as $acc) {
    $stmt = $conn->prepare("SELECT role FROM users WHERE username = ?");
    $stmt->execute([$acc]);
    $role = $stmt->fetchColumn();
    echo "   - Akun '{$acc}': " . ($role ? "ADA (Role: {$role})" : "TIDAK ADA") . "\n";
}

echo "=== VERIFIKASI SELESAI ===\n";
?>
