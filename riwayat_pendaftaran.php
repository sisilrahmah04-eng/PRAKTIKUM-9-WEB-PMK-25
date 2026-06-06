<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
include 'config.php';

$username = $_SESSION['username'];
$role = $_SESSION['role'] ?? 'user';
$userId = $_SESSION['user_id'] ?? 0;

// Query to fetch patient registrations history
if ($role === 'dokter') {
    // If doctor, fetch patients assigned to them
    $stmt = $conn->prepare("
        SELECT p.*, u.username as nama_dokter 
        FROM pendaftaran_pasien p 
        JOIN users u ON p.dokter_id = u.id 
        WHERE p.dokter_id = ? 
        ORDER BY p.id DESC
    ");
    $stmt->execute([$userId]);
} else {
    // If regular user, fetch patients registered by them
    $stmt = $conn->prepare("
        SELECT p.*, u.username as nama_dokter 
        FROM pendaftaran_pasien p 
        JOIN users u ON p.dokter_id = u.id 
        WHERE p.registered_by = ? 
        ORDER BY p.id DESC
    ");
    $stmt->execute([$username]);
}
$patientsList = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pendaftaran — GIAT TBC</title>
    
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
                    <a href="pendaftaran.php">Pendaftaran Pasien</a>
                <?php endif; ?>
                <a href="riwayat_pendaftaran.php" class="active">Riwayat Pendaftaran</a>
            </div>
            <div class="user-info">
                <span>Halo, <b><?php echo htmlspecialchars($username); ?></b> (<?php echo ucfirst($role); ?>)</span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 40px;">
        <header class="hero" style="padding: 20px 0 40px 0;">
            <div class="badge">📋 Rekam Jejak Pasien</div>
            <h1>Riwayat Pendaftaran Pasien</h1>
            <p>Daftar riwayat pendaftaran pasien TBC beserta status konfirmasi dan catatan saran dari dokter pemeriksa.</p>
        </header>

        <div class="card animate-fade-in">
            <h2>
                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                Daftar Riwayat Pasien
            </h2>

            <?php if (empty($patientsList)): ?>
                <div class="empty-state" style="padding: 60px 20px; text-align: center;">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 48px; height: 48px; color: var(--text-muted); margin-bottom: 16px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <p style="color: var(--text-muted);">Belum ada data riwayat pendaftaran pasien.</p>
                </div>
            <?php else: ?>
                <div class="table-glass" style="margin-top: 20px;">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 80px;">No.</th>
                                <th>Pasien</th>
                                <th>Info Medis & Gejala</th>
                                <th>Alamat</th>
                                <th>Dokter Pemeriksa</th>
                                <th>Status Konfirmasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            foreach ($patientsList as $p): 
                            ?>
                                <tr>
                                    <td><span style="color: var(--primary); font-weight: 600;">#<?php echo $no++; ?></span></td>
                                    <td>
                                        <div style="font-weight: 600; color: var(--text-main);"><?php echo htmlspecialchars($p['nama_pasien']); ?></div>
                                        <div style="font-size: 0.8rem; color: var(--text-muted);"><?php echo $p['umur']; ?> Tahun · <?php echo htmlspecialchars($p['jenis_kelamin']); ?></div>
                                        <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;">HP: <?php echo htmlspecialchars($p['no_hp']); ?></div>
                                    </td>
                                    <td>
                                        <div style="font-size: 0.8rem; font-weight: 600; color: var(--text-main);">Gejala:</div>
                                        <div style="font-size: 0.8rem; color: #ef4444; line-height: 1.4;"><?php echo htmlspecialchars($p['gejala']); ?></div>
                                        <?php if ($role === 'dokter'): ?>
                                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 8px;">
                                                Didaftarkan oleh: <b><?php echo htmlspecialchars($p['registered_by']); ?></b>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td style="max-width: 250px; font-size: 0.82rem; color: var(--text-muted); line-height: 1.4;">
                                        <?php echo nl2br(htmlspecialchars($p['alamat'])); ?>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; font-size: 0.85rem; color: var(--text-main);">Dr. <?php echo htmlspecialchars($p['nama_dokter']); ?></div>
                                    </td>
                                    <td>
                                        <div style="margin-bottom: 8px;">
                                            <?php if ($p['status_konfirmasi'] === 'Diterima'): ?>
                                                <span class="badge-status badge-approved">Diterima</span>
                                            <?php elseif ($p['status_konfirmasi'] === 'Ditolak'): ?>
                                                <span class="badge-status badge-rejected">Ditolak</span>
                                            <?php else: ?>
                                                <span class="badge-status badge-waiting">Menunggu</span>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <?php if (!empty($p['catatan_dokter'])): ?>
                                            <?php 
                                                $notesClass = '';
                                                if ($p['status_konfirmasi'] === 'Diterima') $notesClass = 'approved';
                                                if ($p['status_konfirmasi'] === 'Ditolak') $notesClass = 'rejected';
                                            ?>
                                            <div class="doctor-notes <?php echo $notesClass; ?>" style="margin-top: 8px;">
                                                <strong>Catatan Dokter:</strong><br>
                                                <?php echo nl2br(htmlspecialchars($p['catatan_dokter'])); ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="main-footer" style="margin-top: 80px;">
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
