<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
include 'config.php';

$username = $_SESSION['username'];
$role = $_SESSION['role'] ?? 'user';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register_patient') {
    $nama_pasien = htmlspecialchars($_POST['nama_pasien']);
    $umur = intval($_POST['umur']);
    $jenis_kelamin = htmlspecialchars($_POST['jenis_kelamin']);
    $alamat = htmlspecialchars($_POST['alamat']);
    $no_hp = htmlspecialchars($_POST['no_hp']);
    
    // Process symptoms checklist
    $gejala_arr = $_POST['gejala'] ?? [];
    $gejala = implode(', ', array_map('htmlspecialchars', $gejala_arr));
    if (empty($gejala)) {
        $gejala = 'Tidak ada gejala spesifik';
    }
    
    $dokter_id = intval($_POST['dokter_id']);
    
    $stmt = $conn->prepare("INSERT INTO pendaftaran_pasien (nama_pasien, umur, jenis_kelamin, alamat, no_hp, gejala, dokter_id, registered_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nama_pasien, $umur, $jenis_kelamin, $alamat, $no_hp, $gejala, $dokter_id, $username]);
    
    header("Location: pendaftaran.php?success=1");
    exit();
}

// Fetch list of doctors
$doctors = $conn->query("SELECT id, username FROM users WHERE role = 'dokter'")->fetchAll(PDO::FETCH_ASSOC);

// Fetch patient list registered by current user
$stmt = $conn->prepare("
    SELECT p.*, u.username as nama_dokter 
    FROM pendaftaran_pasien p 
    JOIN users u ON p.dokter_id = u.id 
    WHERE p.registered_by = ? 
    ORDER BY p.id DESC
");
$stmt->execute([$username]);
$patientsList = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Pasien — GIAT TBC</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="style.css?v=2.0">
</head>
<body>

    <div class="bg-mesh"></div>
    <div class="bg-grid"></div>

    <nav>
        <div class="nav-container">
            <a href="Beranda.php" class="logo">GIAT<span>TBC</span></a>
            <div class="nav-links">
                <a href="Beranda.php">Beranda</a>
                <a href="Tips_sehat.php">Tips Sehat</a>
                <a href="Gejala_pencegahan.php">Gejala</a>
                <a href="Pencegahan.php">Pencegahan</a>
                <?php if ($role === 'dokter'): ?>
                    <a href="konfirmasi_dokter.php">Konfirmasi Dokter</a>
                <?php else: ?>
                    <a href="pendaftaran.php" class="active">Pendaftaran Pasien</a>
                <?php endif; ?>
                <a href="riwayat_pendaftaran.php">Riwayat Pendaftaran</a>
            </div>
            <div class="user-info">
                <span>Halo, <b><?php echo htmlspecialchars($username); ?></b> (<?php echo ucfirst($role); ?>)</span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="page-container">
        <!-- Left: Form -->
        <div class="animate-fade-in">
            <?php if (isset($_GET['success'])): ?>
                <div class="notification">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Pendaftaran pasien berhasil dikirim! Menunggu konfirmasi dokter pilihan.</span>
                </div>
            <?php endif; ?>

            <?php if ($role === 'dokter'): ?>
                <div class="doctor-banner">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Anda masuk sebagai Dokter. Jika ingin mengonfirmasi pendaftaran pasien, kunjungi menu <a href="konfirmasi_dokter.php" style="color: #0369a1; font-weight: 600;">Konfirmasi Dokter</a>.</span>
                </div>
            <?php endif; ?>

            <div class="card">
                <h2>
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    Form Registrasi Pasien
                </h2>
                
                <form action="pendaftaran.php" method="POST">
                    <input type="hidden" name="action" value="register_patient">
                    
                    <div class="form-group">
                        <label for="nama_pasien">Nama Lengkap Pasien</label>
                        <input type="text" id="nama_pasien" name="nama_pasien" placeholder="Nama pasien" required>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group">
                            <label for="umur">Umur (Tahun)</label>
                            <input type="number" id="umur" name="umur" min="0" max="120" placeholder="Umur" required>
                        </div>
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <div class="gender-options">
                                <label><input type="radio" name="jenis_kelamin" value="Laki-laki" checked> Laki-laki</label>
                                <label><input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="no_hp">No. Handphone / WhatsApp</label>
                        <input type="text" id="no_hp" name="no_hp" placeholder="Contoh: 08123456789" required>
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat Lengkap</label>
                        <textarea id="alamat" name="alamat" rows="3" placeholder="Alamat rumah tinggal..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label>Gejala yang Dirasakan</label>
                        <div class="symptoms-box">
                            <label class="symptom-item">
                                <input type="checkbox" name="gejala[]" value="Batuk > 2 Minggu">
                                Batuk terus-menerus > 2 Minggu
                            </label>
                            <label class="symptom-item">
                                <input type="checkbox" name="gejala[]" value="Demam">
                                Demam berkepanjangan
                            </label>
                            <label class="symptom-item">
                                <input type="checkbox" name="gejala[]" value="Berat Badan Turun">
                                Berat badan turun drastis
                            </label>
                            <label class="symptom-item">
                                <input type="checkbox" name="gejala[]" value="Keringat Malam">
                                Berkeringat malam tanpa sebab
                            </label>
                            <label class="symptom-item">
                                <input type="checkbox" name="gejala[]" value="Sesak Nafas / Nyeri Dada">
                                Sesak nafas atau nyeri dada
                            </label>
                            <label class="symptom-item">
                                <input type="checkbox" name="gejala[]" value="Letih & Lesu">
                                Letih dan Lesu Tanpa Sebab
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="dokter_id">Dokter Pemeriksa Pilihan</label>
                        <select id="dokter_id" name="dokter_id" required>
                            <option value="" disabled selected>Pilih Dokter...</option>
                            <?php foreach ($doctors as $doc): ?>
                                <option value="<?php echo $doc['id']; ?>">Dr. <?php echo htmlspecialchars($doc['username']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn-submit">Kirim Pendaftaran</button>
                </form>
            </div>
        </div>

    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-col brand-col">
                <a href="Beranda.php" class="logo" style="color: white; margin-bottom: 16px; display: inline-flex;">GIAT<span>TBC</span></a>
                <p>Gerakan Indonesia Akhiri Tuberkulosis. Portal informasi terintegrasi untuk pendaftaran pasien, deteksi gejala, dan edukasi pencegahan TBC.</p>
            </div>
            <div class="footer-col links-col">
                <h4>Menu Navigasi</h4>
                <ul>
                    <li><a href="Beranda.php">Beranda</a></li>
                    <li><a href="Tips_sehat.php">Tips Sehat</a></li>
                    <li><a href="Gejala_pencegahan.php">Gejala TBC</a></li>
                    <li><a href="Pencegahan.php">Pencegahan TBC</a></li>
                </ul>
            </div>
            <div class="footer-col contact-col">
                <h4>Afiliasi & Institusi</h4>
                <p>Program Studi Promosi Kesehatan<br>Politeknik Negeri Jember</p>
                <p style="margin-top: 10px; font-size: 0.82rem; opacity: 0.7;">Jl. Mastrip, Krajan Timur, Sumbersari, Kec. Sumbersari, Jember, Jawa Timur 68121</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 GIAT TBC — Promosi Kesehatan Politeknik Negeri Jember. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

</body>
</html>
