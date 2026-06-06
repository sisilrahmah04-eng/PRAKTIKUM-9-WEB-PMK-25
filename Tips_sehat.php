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
    <title>Tips Sehat — GIAT TBC</title>
    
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
                <a href="Tips_sehat.php" class="active">Tips Sehat</a>
                <a href="Gejala_pencegahan.php">Gejala</a>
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
        <div class="badge">🥗 Gaya Hidup Sehat</div>
        <h1>Tips Pola Hidup Sehat</h1>
        <p>Langkah praktis untuk meningkatkan imun, mempercepat pemulihan optimal, dan mencegah penyebaran penyakit TBC.</p>
    </header>

    <main class="tips-container">
        <div class="tips-image">
            <img src="https://pict.sindonews.net/dyn/850/pena/news/2022/03/18/155/716847/5-makanan-untuk-penderita-tbc-bantu-percepat-kesembuhan-egs.jpg" alt="Tips Sehat">
        </div>
        
        <div class="tips-list">
            <div class="tip-card">
                <h3>
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    Nutrisi Seimbang
                </h3>
                <p>Konsumsi makanan bergizi lengkap untuk membantu tubuh melawan infeksi. Prioritaskan makanan kaya:</p>
                <ul>
                    <li><b>Protein Hewani:</b> Ayam, ikan, telur, susu, dan keju.</li>
                    <li><b>Protein Nabati:</b> Tahu, tempe, kacang merah, dan kacang hijau.</li>
                    <li><b>Zat Besi:</b> Bayam, daging merah, dan brokoli.</li>
                    <li><b>Selenium:</b> Ikan, seafood, dan jamur.</li>
                </ul>
            </div>

            <div class="tip-card">
                <h3>
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                    Istirahat Cukup
                </h3>
                <p>Tidur 7-9 jam per malam sangat penting untuk mendukung sistem kekebalan tubuh dalam proses pemulihan sel-sel yang rusak.</p>
            </div>

            <div class="tip-card">
                <h3>
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    Olahraga Teratur
                </h3>
                <p>Olahraga ringan minimal 30 menit, lima kali seminggu, dapat membantu menjaga daya tahan tubuh dan memperbaiki fungsi paru secara bertahap.</p>
            </div>

            <div class="tip-card">
                <h3>
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                    Hindari Rokok & Alkohol
                </h3>
                <p>Zat berbahaya dalam rokok dan alkohol dapat menurunkan efektivitas obat TBC dan memperburuk kerusakan pada organ paru-paru.</p>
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
