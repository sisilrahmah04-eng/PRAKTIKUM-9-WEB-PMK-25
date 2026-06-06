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
    <title>Gejala TBC — GIAT TBC</title>
    
    <!-- Modern Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
                <a href="Gejala_pencegahan.php" class="active">Gejala</a>
                <a href="Pencegahan.php">Pencegahan</a>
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
        <div class="badge">🩺 Deteksi Dini TBC</div>
        <h1>Gejala Umum TBC</h1>
        <p>Kenali tanda-tandanya sedini mungkin untuk penanganan dan pengobatan medis yang lebih efektif.</p>
    </header>

    <main class="content-wrapper" style="max-width:1240px;margin:0 auto 80px;padding:0 24px;display:flex;flex-direction:column;align-items:center;gap:40px;">
        <div class="image-box">
            <img src="https://unair.ac.id/wp-content/uploads/2025/11/TBC-paru-X-pencahayaan.webp" alt="Gejala TBC" style="width: 100%; border-radius: var(--radius-md); display: block; box-shadow: var(--shadow-lg);">
        </div>

        <div class="symptoms-grid">
            <div class="symptom-card">
                <div class="symptom-icon-wrapper">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 100-6 3 3 0 000 6z" />
                    </svg>
                </div>
                <h4>Batuk Berkelanjutan</h4>
                <p>Batuk berdahak atau kering selama lebih dari 2-3 minggu, terkadang disertai dahak bercampur darah.</p>
            </div>
            <div class="symptom-card">
                <div class="symptom-icon-wrapper">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h4>Nyeri Dada</h4>
                <p>Rasa sakit atau tidak nyaman di bagian dada saat bernapas dalam-dalam, bersin, atau batuk.</p>
            </div>
            <div class="symptom-card">
                <div class="symptom-icon-wrapper">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z" />
                    </svg>
                </div>
                <h4>Demam Ringan</h4>
                <p>Demam berkepanjangan yang hilang timbul, biasanya dirasakan memburuk pada sore atau malam hari.</p>
            </div>
            <div class="symptom-card">
                <div class="symptom-icon-wrapper">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </div>
                <h4>Keringat Malam</h4>
                <p>Keluar keringat berlebihan secara terus-menerus pada malam hari meskipun udara sejuk.</p>
            </div>
            <div class="symptom-card">
                <div class="symptom-icon-wrapper">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6" />
                    </svg>
                </div>
                <h4>Berat Badan Turun</h4>
                <p>Mengalami penurunan nafsu makan yang drastis sehingga berat badan turun secara signifikan.</p>
            </div>
            <div class="symptom-card">
                <div class="symptom-icon-wrapper">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h4>Lelah & Lesu</h4>
                <p>Tubuh terasa sangat lemah, tidak bertenaga, dan cepat lelah bahkan tanpa aktivitas berat.</p>
            </div>
        </div>

        <div class="alert-box">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <div>
                <p class="alert-title">Penting!</p>
                <p class="alert-desc">Jika Anda atau kerabat mengalami minimal 3 dari gejala-gejala di atas, segeralah:</p>
                <ul style="margin-top: 8px; padding-left: 20px; display: grid; gap: 6px; font-size: 0.92rem; color: #78350f; line-height: 1.5;">
                    <li style="list-style-type: disc; margin-left: 10px;">Lakukan pemeriksaan dahak secara medis.</li>
                    <li style="list-style-type: disc; margin-left: 10px;">Lakukan rontgen paru-paru di Puskesmas atau RS terdekat.</li>
                </ul>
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
</html>
