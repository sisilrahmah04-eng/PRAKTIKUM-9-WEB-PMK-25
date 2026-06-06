<?php
include 'config.php';

echo "<h2>Starting Database Migration...</h2>";

try {
    // 1. Tambah kolom role ke users jika belum ada
    $checkRole = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
    if ($checkRole->rowCount() == 0) {
        $conn->exec("ALTER TABLE users ADD COLUMN role VARCHAR(20) DEFAULT 'user'");
        echo "<p style='color: green;'>✓ Kolom 'role' berhasil ditambahkan ke tabel 'users'.</p>";
    } else {
        echo "<p style='color: blue;'>i Kolom 'role' sudah ada pada tabel 'users'.</p>";
    }

    // 2. Buat tabel pendaftaran_pasien
    $createTableQuery = "
    CREATE TABLE IF NOT EXISTS pendaftaran_pasien (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama_pasien VARCHAR(100) NOT NULL,
        umur INT NOT NULL,
        jenis_kelamin VARCHAR(15) NOT NULL,
        alamat TEXT NOT NULL,
        no_hp VARCHAR(20) NOT NULL,
        gejala TEXT NOT NULL,
        dokter_id INT NOT NULL,
        registered_by VARCHAR(50) NOT NULL,
        status_konfirmasi VARCHAR(30) DEFAULT 'Menunggu Konfirmasi',
        catatan_dokter TEXT DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (dokter_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    
    $conn->exec($createTableQuery);
    echo "<p style='color: green;'>✓ Tabel 'pendaftaran_pasien' berhasil dibuat/diverifikasi.</p>";

    // 3. Seeding akun demo
    $demoUsers = [
        ['username' => 'dokter_rian', 'role' => 'dokter'],
        ['username' => 'dokter_tanzila', 'role' => 'dokter'],
        ['username' => 'dokter_renata', 'role' => 'dokter'],
        ['username' => 'dokter_intan', 'role' => 'dokter'],
        ['username' => 'kader_tbc', 'role' => 'user']
    ];

    $passwordHash = password_hash('password123', PASSWORD_DEFAULT);

    foreach ($demoUsers as $user) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$user['username']]);
        if ($stmt->rowCount() == 0) {
            $insert = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $insert->execute([$user['username'], $passwordHash, $user['role']]);
            echo "<p style='color: green;'>✓ Demo user '{$user['username']}' ({$user['role']}) berhasil dibuat (Password: <b>password123</b>).</p>";
        } else {
            // Update role jika user sudah ada tapi role-nya belum disesuaikan
            $update = $conn->prepare("UPDATE users SET role = ? WHERE username = ?");
            $update->execute([$user['role'], $user['username']]);
            echo "<p style='color: blue;'>i Demo user '{$user['username']}' sudah ada. Peran disinkronkan ke '{$user['role']}'.</p>";
        }
    }

    echo "<h3 style='color: darkgreen;'>Database Migration Completed Successfully!</h3>";
    echo "<p><a href='Beranda.php'>Kembali ke Beranda</a></p>";

} catch (PDOException $e) {
    echo "<h3 style='color: red;'>Migration Failed!</h3>";
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>
