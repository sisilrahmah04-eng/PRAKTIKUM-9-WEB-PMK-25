<?php
include 'config.php';
session_start();
if (!isset($_SESSION['username'])) header("Location: index.php");

$id = $_GET['id'];

if($_POST){
    $stmt = $conn->prepare("UPDATE data SET nama=?, email=? WHERE id=?");
    $stmt->execute([$_POST['nama'], $_POST['email'], $id]);
    header("Location: Beranda.php");
    exit;
}

$data = $conn->prepare("SELECT * FROM data WHERE id=?");
$data->execute([$id]);
$row = $data->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data — Secure Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #10b981;
            --primary-dark: #059669;
            --primary-light: #d1fae5;
            --bg-page: #f8fafc;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --input-bg: #f8fafc;
            --transition: all 0.3s ease;
        }

        /* ===== Reset & Base ===== */
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg-page);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: 
                radial-gradient(at 0% 0%, rgba(16, 185, 129, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(16, 185, 129, 0.08) 0px, transparent 50%);
        }

        .edit-container { position: relative; z-index: 10; width: 100%; max-width: 440px; padding: 20px; }
        
        .edit-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
            animation: cardUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        @keyframes cardUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .edit-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 24px;
            border-radius: 18px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.3);
        }

        .edit-icon svg { width: 30px; height: 30px; color: #fff; }

        h1 { font-size: 1.75rem; font-weight: 700; text-align: center; margin-bottom: 8px; letter-spacing: -0.02em; color: var(--text-main); }
        .subtitle { font-size: 0.95rem; color: var(--text-muted); text-align: center; margin-bottom: 32px; }

        .form-group { margin-bottom: 24px; }
        .form-group label { display: block; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em; color: var(--text-muted); margin-bottom: 10px; }
        
        input {
            width: 100%;
            padding: 16px;
            background: var(--input-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            font-family: inherit;
            font-size: 1rem;
            color: var(--text-main);
            outline: none;
            transition: var(--transition);
        }

        input:focus {
            border-color: var(--primary);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }

        .btn-row { display: flex; gap: 12px; margin-top: 32px; }
        
        .btn-save {
            flex: 1.5;
            padding: 16px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 16px;
            font-family: inherit;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-save:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 12px 24px -8px rgba(16, 185, 129, 0.3); }
        
        .btn-back {
            flex: 1;
            padding: 16px;
            background: #f1f5f9;
            border: 1px solid var(--border);
            color: var(--text-muted);
            border-radius: 16px;
            font-family: inherit;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-back:hover { background: #e2e8f0; color: var(--text-main); }

        @media (max-width: 480px) { .edit-card { padding: 32px 24px; } .btn-row { flex-direction: column; } }
    </style>
</head>
<body>
<div class="bg-mesh"></div>

<div class="edit-container">
    <div class="edit-card">
        <div class="edit-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
        </div>
        <h1>Edit Data</h1>
        <p class="subtitle">Perbarui informasi data #<?php echo htmlspecialchars($id); ?></p>

        <form method="POST" id="edit-form">
            <div class="form-group">
                <label for="input-nama">Nama Lengkap</label>
                <input type="text" name="nama" id="input-nama" value="<?php echo htmlspecialchars($row['nama']); ?>" required>
            </div>
            <div class="form-group">
                <label for="input-email">Alamat Email</label>
                <input type="email" name="email" id="input-email" value="<?php echo htmlspecialchars($row['email']); ?>" required>
            </div>
            <div class="btn-row">
                <button type="submit" class="btn-save">Simpan Perubahan</button>
                <a href="Beranda.php" class="btn-back">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
