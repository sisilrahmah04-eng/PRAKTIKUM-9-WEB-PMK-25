<?php
session_start();
if (!isset($_SESSION['username']) || ($_SESSION['role'] ?? '') !== 'dokter') {
    header('Location: index.php');
    exit();
}
include 'config.php';
$patientId = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($patientId <= 0) {
    echo "Invalid patient ID.";
    exit();
}
// Fetch patient data ensuring the doctor owns this record
$stmt = $conn->prepare('SELECT * FROM pendaftaran_pasien WHERE id = ? AND dokter_id = ?');
$stmt->execute([$patientId, $_SESSION['user_id']]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$patient) {
    echo "Patient not found or you do not have permission to view this record.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftaran Pasien</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #059669;
            --primary-dark: #047857;
            --bg-page: #f0fdf6;
            --bg-card: rgba(255, 255, 255, 0.85);
            --text-main: #064e3b;
            --text-secondary: #1e293b;
            --text-muted: #64748b;
            --border: rgba(5, 150, 105, 0.15);
            --radius-md: 20px;
            --transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        * {margin:0;padding:0;box-sizing:border-box;}
        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg-page);
            color: var(--text-secondary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: 
                radial-gradient(at 0% 0%, rgba(5, 150, 105, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(6, 182, 212, 0.05) 0px, transparent 50%);
            padding: 24px;
        }
        .container {width:100%;max-width:640px;position:relative;z-index:10;}
        .card {
            background: var(--bg-card);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-radius: var(--radius-md);
            padding: 40px;
            box-shadow: 
                0 30px 60px -15px rgba(6, 78, 59, 0.12),
                inset 0 0 0 1.5px rgba(255, 255, 255, 0.6);
            border: 1px solid var(--border);
            transition: var(--transition);
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 
                0 30px 60px -15px rgba(6, 78, 59, 0.12),
                0 0 30px rgba(5, 150, 105, 0.15),
                inset 0 0 0 1.5px rgba(255, 255, 255, 0.85);
            border-color: rgba(5, 150, 105, 0.28);
        }
        h1 {
            font-size: 1.85rem;
            font-weight: 800;
            color: var(--text-main);
            margin-bottom: 24px;
            letter-spacing: -0.02em;
            border-bottom: 1.5px solid var(--border);
            padding-bottom: 12px;
        }
        .field {
            margin-bottom: 18px;
            border-bottom: 1px solid rgba(5, 150, 105, 0.06);
            padding-bottom: 10px;
        }
        .field:last-of-type {
            border-bottom: none;
            padding-bottom: 0;
            margin-bottom: 28px;
        }
        .label {
            font-weight: 700;
            color: var(--text-muted);
            margin-bottom: 4px;
            display: block;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .value {
            font-size: 1.05rem;
            font-weight: 500;
            color: var(--text-secondary);
        }
        a.back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
            font-size: 0.95rem;
            transition: var(--transition);
        }
        a.back:hover {
            color: var(--primary-dark);
            transform: translateX(-4px);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Detail Pendaftaran Pasien</h1>
            <div class="field"><span class="label">Nama Pasien</span><div class="value"><?php echo htmlspecialchars($patient['nama_pasien']); ?></div></div>
            <div class="field"><span class="label">Umur</span><div class="value"><?php echo $patient['umur']; ?> tahun</div></div>
            <div class="field"><span class="label">Jenis Kelamin</span><div class="value"><?php echo htmlspecialchars($patient['jenis_kelamin']); ?></div></div>
            <div class="field"><span class="label">Gejala</span><div class="value"><?php echo htmlspecialchars($patient['gejala']); ?></div></div>
            <div class="field"><span class="label">No HP</span><div class="value"><?php echo htmlspecialchars($patient['no_hp']); ?></div></div>
            <div class="field"><span class="label">Alamat</span><div class="value"><?php echo nl2br(htmlspecialchars($patient['alamat'])); ?></div></div>
            <div class="field"><span class="label">Catatan Dokter (Jika ada)</span><div class="value"><?php echo nl2br(htmlspecialchars($patient['catatan_dokter'] ?? '-')); ?></div></div>
            <div class="field"><span class="label">Status Konfirmasi</span><div class="value"><?php echo htmlspecialchars($patient['status_konfirmasi'] ?? 'Menunggu'); ?></div></div>
            <a href="konfirmasi_dokter.php" class="back">← Kembali ke Daftar Konfirmasi</a>
        </div>
    </div>
</body>
</html>
