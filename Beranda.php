<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
include 'config.php';

$dataList = $conn->query("SELECT * FROM data");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda — GIAT TBC</title>
    <meta name="description" content="Gerakan Indonesia Akhiri Tuberkulosis - Portal informasi dan pendaftaran pasien TBC.">
    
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
                <a href="Beranda.php" class="active">Beranda</a>
                <a href="Tips_sehat.php">Tips Sehat</a>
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
        <div class="badge">🏥 Promosi Kesehatan 2026</div>
        <h1>Gerakan Indonesia Akhiri Tuberkulosis</h1>
        <p>Bersama kita bisa menghentikan penyebaran TBC melalui deteksi dini, pengobatan yang tepat, dan edukasi masyarakat secara berkelanjutan.</p>
    </header>

    <section class="content-card">
        <div class="glass-panel">
            <div class="image-box">
                <img src="https://nos.wjv-1.neo.id/rspi-assets-production/rspi-api/uploads/MTc0Mjg5MDkxNzU3MQ==.jpg" alt="Info TBC">
            </div>
            <div class="text-content">
                <h2>Apa itu Tuberkulosis?</h2>
                <ul style="margin: 16px 0; padding-left: 20px; color: var(--text-secondary); display: grid; gap: 10px; line-height: 1.6;">
                    <li style="list-style-type: disc; margin-left: 15px;"><b>Penyakit Menular:</b> Disebabkan oleh bakteri <i>Mycobacterium tuberculosis</i> yang menyerang paru-paru.</li>
                    <li style="list-style-type: disc; margin-left: 15px;"><b>Penularan Udara:</b> Menyebar ketika penderita TBC aktif batuk, bersin, atau berbicara.</li>
                    <li style="list-style-type: disc; margin-left: 15px;"><b>Pencegahan &amp; Pengobatan:</b> Dapat disembuhkan total dengan konsumsi obat secara teratur selama 6-9 bulan sesuai petunjuk dokter.</li>
                </ul>
                <div style="margin-top: 24px;">
                    <a href="https://share.google/76Seau4crayfLEFfv" target="_blank" class="btn-submit" style="text-decoration: none; display: inline-flex;">Klik di sini untuk tinjauan ke jurnal</a>
                </div>
            </div>
        </div>
    </section>

    <section class="team-section">
        <div class="section-header">
            <h3>Tim Pengembang GIAT TBC</h3>
            <p style="color: var(--text-muted);">Mahasiswa Promosi Kesehatan Politeknik Negeri Jember</p>
        </div>
        <div class="team-grid">
            <div class="team-card">
                <img src="rian.jpeg" alt="Rian">
                <h4>Rian Febrian Arifin</h4>
                <h5>NIM: G43251069</h5>
                <div class="team-card-socials">
                    <a href="https://www.instagram.com/ryyaannn04?igsh=YWl2bmptcXplM3dj" target="_blank" aria-label="Instagram">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="team-card">
                <img src="sisil.jpeg" alt="Tanzilatur">
                <h4>Tanzilatur Rahmah</h4>
                <h5>NIM: G43250976</h5>
                <div class="team-card-socials">
                    <a href="https://www.instagram.com/_.cyciii?igsh=MXg0ODhoMXh1YzE0bA==" target="_blank" aria-label="Instagram">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="team-card">
                <img src="renata.jpeg" alt="Renata">
                <h4>Renata Eka Afrilia</h4>
                <h5>NIM: G43251003</h5>
                <div class="team-card-socials">
                    <a href="https://www.instagram.com/rnt.eka_?igsh=YWxqMTF6bHlrMmdm" target="_blank" aria-label="Instagram">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="team-card">
                <img src="intan.jpeg" alt="Intan">
                <h4>Nur Intan Dwi P.R</h4>
                <h5>NIM: G43251061</h5>
                <div class="team-card-socials">
                    <a href="https://www.instagram.com/intn_xxcyh?igsh=MW00a2tlMTZuMHM1ZA==" target="_blank" aria-label="Instagram">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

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
            <p>2026 GIAT TBC — Promosi Kesehatan Politeknik Negeri Jember. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

</body>
</html>
