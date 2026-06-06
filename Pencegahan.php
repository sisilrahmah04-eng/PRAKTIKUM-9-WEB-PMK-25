<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencegahan TBC — GIAT TBC</title>
    
    <!-- Modern Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="style.css?v=2.1">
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
                <a href="Pencegahan.php" class="active">Pencegahan</a>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'dokter'): ?>
                    <a href="konfirmasi_dokter.php">Konfirmasi Dokter</a>
                <?php else: ?>
                    <a href="pendaftaran.php">Pendaftaran Pasien</a>
                <?php endif; ?>
                <a href="riwayat_pendaftaran.php">Riwayat Pendaftaran</a>
            </div>
            <div class="user-info">
                <span>Halo, <b><?php echo htmlspecialchars($_SESSION['username']); ?></b> (<?php echo ucfirst($_SESSION['role'] ?? 'user'); ?>)</span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <header class="hero">
        <div class="badge">🛡️ Protokol Kesehatan</div>
        <h1>Pencegahan TBC</h1>
        <p>Lindungi diri, keluarga, dan lingkungan sekitar Anda dengan langkah-langkah pencegahan yang tepat dan disiplin.</p>
    </header>

    <main class="content-container">
        <div class="image-sticky">
            <div class="image-card">
                <img src="https://pantirapih.or.id/rspr/wp-content/uploads/2022/03/TB-2.jpg" alt="Pencegahan TBC">
            </div>
            <div class="image-card">
                <img src="data:image/webp;base64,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" alt="Gaya Hidup Sehat">
            </div>
        </div>

        <div class="prevention-steps">
            <div class="step-card">
                <div class="step-number">1</div>
                <div class="step-info">
                    <h4>Vaksinasi BCG</h4>
                    <p>Memberikan perlindungan dasar bagi bayi dan anak-anak terhadap bentuk TBC yang berat.</p>
                </div>
            </div>

            <div class="step-card">
                <div class="step-number">2</div>
                <div class="step-info">
                    <h4>Ventilasi & Sinar Matahari</h4>
                    <p>Pastikan sirkulasi udara baik dan biarkan sinar matahari masuk ke rumah. Bakteri TBC akan mati jika terpapar sinar matahari langsung.</p>
                </div>
            </div>

            <div class="step-card">
                <div class="step-number">3</div>
                <div class="step-info">
                    <h4>Etika Batuk</h4>
                    <p>Tutup mulut dan hidung dengan tisu atau siku saat batuk/bersin, serta tidak meludah sembarangan.</p>
                </div>
            </div>

            <div class="step-card">
                <div class="step-number">4</div>
                <div class="step-info">
                    <h4>Gaya Hidup Sehat</h4>
                    <p>Konsumsi nutrisi bergizi dan hindari merokok untuk menjaga imunitas tubuh tetap prima.</p>
                </div>
            </div>

            <div class="step-card">
                <div class="step-number">5</div>
                <div class="step-info">
                    <h4>Hindari Kontak Erat</h4>
                    <p>Batasi kontak dengan penderita TBC aktif atau gunakan masker saat harus berinteraksi.</p>
                </div>
            </div>

            <div class="step-card">
                <div class="step-number">6</div>
                <div class="step-info">
                    <h4>Kebersihan Alas Tidur</h4>
                    <p>Rutin menjemur kasur, bantal, dan sprei untuk menjaga lingkungan tetap kering dan sehat.</p>
                </div>
            </div>
        </div>
    </main>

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
