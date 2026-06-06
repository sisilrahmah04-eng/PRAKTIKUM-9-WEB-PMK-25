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

// Access restriction
$accessGranted = ($role === 'dokter');

// Handle status confirmation POST
if ($accessGranted && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'confirm_patient') {
    $patientId = intval($_POST['patient_id']);
    $status = htmlspecialchars($_POST['status_konfirmasi']);
    $notes = htmlspecialchars($_POST['catatan_dokter']);
    
    // Ensure the doctor only updates patients assigned to them
    $stmt = $conn->prepare("UPDATE pendaftaran_pasien SET status_konfirmasi = ?, catatan_dokter = ? WHERE id = ? AND dokter_id = ?");
    $stmt->execute([$status, $notes, $patientId, $userId]);
    
    header("Location: konfirmasi_dokter.php?success=1");
    exit();
}

// Fetch patients for this doctor
$patientsList = [];
if ($accessGranted) {
    $stmt = $conn->prepare("
        SELECT * FROM pendaftaran_pasien 
        WHERE dokter_id = ? 
        ORDER BY id DESC
    ");
    $stmt->execute([$userId]);
    $patientsList = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Dokter — GIAT TBC</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="style.css?v=2.0">
</head>
<body>

    <div class="bg-mesh"></div>
    <div class="bg-grid"></div>

    <?php if (!$accessGranted): ?>
        <div class="denied-card">
            <div class="denied-icon">
                <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <h2>Akses Ditolak</h2>
            <p>Halaman ini hanya dapat diakses oleh akun dengan peran <b>Dokter</b>. Akun Anda saat ini terdaftar sebagai <b><?php echo ucfirst($role); ?></b>.</p>
            <a href="Beranda.php" class="btn-home">Kembali ke Beranda</a>
        </div>
    <?php else: ?>

        <nav>
            <div class="nav-container">
                <a href="Beranda.php" class="logo">GIAT<span>TBC</span></a>
                <div class="nav-links">
                    <a href="Beranda.php">Beranda</a>
                    <a href="Tips_sehat.php">Tips Sehat</a>
                    <a href="Gejala_pencegahan.php">Gejala</a>
                    <a href="Pencegahan.php">Pencegahan</a>
                    <a href="konfirmasi_dokter.php" class="active">Konfirmasi Dokter</a>
                    <a href="riwayat_pendaftaran.php">Riwayat Pendaftaran</a>
                </div>
                <div class="user-info">
                    <span>Halo, <b>Dr. <?php echo htmlspecialchars($username); ?></b> (<?php echo ucfirst($role); ?>)</span>
                    <a href="logout.php" class="btn-logout">Logout</a>
                </div>
            </div>
        </nav>

        <div class="container" style="margin-top: 40px;">
            <div class="header-section">
                <h1>Konfirmasi Pendaftaran Pasien</h1>
                <p>Kelola dan evaluasi data registrasi pasien TBC yang ditujukan kepada Anda.</p>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="notification">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Status pasien berhasil diperbarui!</span>
                </div>
            <?php endif; ?>

            <div class="card animate-fade-in">
                <h2>
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    Daftar Pasien Anda
                </h2>

                <?php if (empty($patientsList)): ?>
                    <div class="empty-state">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <p>Belum ada data pendaftaran pasien yang diajukan ke Anda.</p>
                    </div>
                <?php else: ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Pasien</th>
                                    <th>Info Medis & Kontak</th>
                                    <th>Didaftarkan Oleh</th>
                                    <th>Status</th>
                                    <th>Detail</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($patientsList as $p): ?>
                                    <tr id="row-<?php echo $p['id']; ?>">
                                        <td><span style="color: var(--primary); font-weight: 600;">#<?php echo $p['id']; ?></span></td>
                                        <td>
                                            <div style="font-weight: 600; color: var(--text-main);"><?php echo htmlspecialchars($p['nama_pasien']); ?></div>
                                            <div style="font-size: 0.8rem; color: var(--text-muted);"><?php echo $p['umur']; ?> Tahun · <?php echo htmlspecialchars($p['jenis_kelamin']); ?></div>
                                        </td>
                                        <td>
                                            <div style="font-size: 0.8rem; color: #ef4444;"><strong style="color:var(--text-main);">Gejala:</strong> <?php echo htmlspecialchars($p['gejala']); ?></div>
                                            <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;"><strong style="color:var(--text-main);">HP:</strong> <?php echo htmlspecialchars($p['no_hp']); ?></div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 500; font-size: 0.85rem;"><?php echo htmlspecialchars($p['registered_by']); ?></div>
                                            <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo date('d M Y H:i', strtotime($p['created_at'])); ?></div>
                                        </td>
                                        <td>
                                            <?php if ($p['status_konfirmasi'] === 'Diterima'): ?>
                                                <span class="badge-status badge-approved">Diterima</span>
                                            <?php elseif ($p['status_konfirmasi'] === 'Ditolak'): ?>
                                                <span class="badge-status badge-rejected">Ditolak</span>
                                            <?php else: ?>
                                                <span class="badge-status badge-waiting">Menunggu</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="detail_pendaftaran.php?id=<?php echo $p['id']; ?>" class="btn-action-accept" style="background:var(--primary);color:white;border-color:var(--primary);">Detail</a>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 8px;">
                                                <button class="btn-action-accept" onclick="openConfirmForm(<?php echo $p['id']; ?>, 'Diterima')">
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                                    Terima
                                                </button>
                                                <button class="btn-action-reject" onclick="openConfirmForm(<?php echo $p['id']; ?>, 'Ditolak')">
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                    Tolak
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Expandable Form Row -->
                                    <tr id="expand-<?php echo $p['id']; ?>" class="expand-row">
                                        <td colspan="7">
                                            <div class="expand-content">
                                                <form action="konfirmasi_dokter.php" method="POST">
                                                    <input type="hidden" name="action" value="confirm_patient">
                                                    <input type="hidden" name="patient_id" value="<?php echo $p['id']; ?>">
                                                    <input type="hidden" name="status_konfirmasi" id="status-<?php echo $p['id']; ?>" value="<?php echo htmlspecialchars($p['status_konfirmasi']); ?>">
                                                    
                                                    <h4 id="title-<?php echo $p['id']; ?>" style="margin-bottom: 16px; font-weight: 700; font-size: 1.05rem;">Konfirmasi Tindakan</h4>
                                                    
                                                    <div class="form-grid">
                                                        <div>
                                                            <div style="margin-bottom: 12px;">
                                                                <strong>Alamat Pasien:</strong><br>
                                                                <span style="color: var(--text-muted); font-size: 0.85rem;"><?php echo nl2br(htmlspecialchars($p['alamat'])); ?></span>
                                                            </div>
                                                            <div class="form-group" style="margin-bottom: 0;">
                                                                <label for="notes-<?php echo $p['id']; ?>">Catatan Dokter / Saran & Jadwal Konsultasi</label>
                                                                <textarea id="notes-<?php echo $p['id']; ?>" name="catatan_dokter" rows="3" placeholder="Masukkan rekomendasi medis, jadwal periksa dahak, resep obat, dll..." required><?php echo htmlspecialchars($p['catatan_dokter'] ?? ''); ?></textarea>
                                                            </div>
                                                        </div>
                                                        
                                                        <div style="display: flex; flex-direction: column; justify-content: flex-end;">
                                                            <div style="background: #fff; padding: 16px; border-radius: 12px; border: 1px solid var(--border); margin-bottom: 8px;">
                                                                <p style="font-size: 0.8rem; color: var(--text-muted); line-height: 1.4;">
                                                                    Silakan lengkapi saran medis atau instruksi di samping, kemudian konfirmasi pilihan Anda.
                                                                </p>
                                                            </div>
                                                            <div class="confirm-btn-group">
                                                                <button type="submit" id="submit-btn-<?php echo $p['id']; ?>" class="btn-save-confirm">Simpan Tindakan</button>
                                                                <button type="button" class="btn-cancel-confirm" onclick="closeConfirmForm(<?php echo $p['id']; ?>)">Batal</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <script>
            function openConfirmForm(patientId, status) {
                const formRow = document.getElementById('expand-' + patientId);
                const statusInput = document.getElementById('status-' + patientId);
                const titleEl = document.getElementById('title-' + patientId);
                const submitBtn = document.getElementById('submit-btn-' + patientId);
                
                statusInput.value = status;
                
                if (status === 'Diterima') {
                    titleEl.innerHTML = '<span style="color: #15803d; display: flex; align-items: center; gap: 6px;"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Konfirmasi: Terima Pendaftaran Pasien</span>';
                    submitBtn.textContent = 'Konfirmasi Terima';
                    submitBtn.style.background = '#10b981';
                } else {
                    titleEl.innerHTML = '<span style="color: #b91c1c; display: flex; align-items: center; gap: 6px;"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Konfirmasi: Tolak Pendaftaran Pasien</span>';
                    submitBtn.textContent = 'Konfirmasi Tolak';
                    submitBtn.style.background = '#ef4444';
                }
                
                if (formRow.style.display === 'table-row') {
                    if (formRow.dataset.status === status) {
                        formRow.style.display = 'none';
                    } else {
                        formRow.dataset.status = status;
                    }
                } else {
                    const allExpands = document.querySelectorAll('.expand-row');
                    allExpands.forEach(row => row.style.display = 'none');
                    
                    formRow.style.display = 'table-row';
                    formRow.dataset.status = status;
                }
            }

            function closeConfirmForm(patientId) {
                const formRow = document.getElementById('expand-' + patientId);
                formRow.style.display = 'none';
            }
        </script>

    <?php endif; ?>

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
