<?php ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — GIAT TBC</title>
    <meta name="description" content="Buat akun baru untuk mengakses portal GIAT TBC.">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="style.css?v=2.0">
</head>
<body class="auth-page">

    <div class="bg-mesh"></div>
    <div class="bg-grid"></div>

    <div class="register-wrapper">
        <div class="register-card">
            <div class="header">
                <div class="logo-box">
                    <img src="tbc_lungs.png" alt="Logo GIAT TBC" style="width: 100%; height: 100%; object-fit: cover; border-radius: inherit;">
                </div>
                <h1>Buat Akun</h1>
                <p class="subtitle">Daftar untuk mengakses portal GIAT TBC</p>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="msg msg-error">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span><?php echo htmlspecialchars($_GET['error']); ?></span>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['success'])): ?>
                <div class="msg msg-success">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>Registrasi berhasil! Silakan login.</span>
                </div>
            <?php endif; ?>

            <form method="POST" action="proses_register.php">
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="text" name="username" placeholder="Username" required autocomplete="username">
                        <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <select name="role" required>
                            <option value="user">Pasien / Kader Kesehatan</option>
                            <option value="dokter">Dokter Spesialis / Umum</option>
                        </select>
                        <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="password" name="password" id="reg-password" placeholder="Password" required autocomplete="new-password">
                        <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <div class="strength-container">
                        <div class="strength-bar"><div class="strength-fill" id="strength-fill"></div></div>
                        <small class="strength-text" id="strength-text">Minimal 6 karakter</small>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required autocomplete="new-password">
                        <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Daftar Sekarang</button>
            </form>

            <div class="divider"><span>atau</span></div>

            <div class="footer-text">
                Sudah punya akun? <a href="index.php">Masuk di sini</a>
            </div>
        </div>
    </div>

    <script>
        const passwordInput = document.getElementById('reg-password');
        const strengthFill = document.getElementById('strength-fill');
        const strengthText = document.getElementById('strength-text');

        passwordInput.addEventListener('input', function() {
            const val = this.value;
            let score = 0;
            if (val.length >= 6) score++;
            if (val.length >= 10) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            if (val.length === 0) {
                strengthFill.style.width = '0%';
                strengthText.textContent = 'Minimal 6 karakter';
                strengthText.style.color = 'var(--text-muted)';
            } else if (score <= 2) {
                strengthFill.style.width = '33%';
                strengthFill.style.background = '#ef4444';
                strengthText.textContent = 'Lemah';
                strengthText.style.color = '#ef4444';
            } else if (score <= 4) {
                strengthFill.style.width = '66%';
                strengthFill.style.background = '#f59e0b';
                strengthText.textContent = 'Cukup';
                strengthText.style.color = '#f59e0b';
            } else {
                strengthFill.style.width = '100%';
                strengthFill.style.background = '#10b981';
                strengthText.textContent = 'Sangat Kuat!';
                strengthText.style.color = '#10b981';
            }
        });
    </script>
</body>
</html>
