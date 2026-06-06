<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — GIAT TBC</title>
    <meta name="description" content="Login ke akun GIAT TBC Anda untuk akses portal kesehatan.">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="style.css?v=2.0">
</head>
<body class="auth-page">

    <div class="bg-mesh"></div>
    <div class="bg-grid"></div>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="header">
                <div class="logo-box">
                    <img src="tbc_lungs.png" alt="Logo GIAT TBC" style="width: 100%; height: 100%; object-fit: cover; border-radius: inherit;">
                </div>
                <h1>Selamat Datang</h1>
                <p class="subtitle">Akses Portal GIAT TBC</p>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="msg-error">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['success'])): ?>
                <div class="msg-success">
                    Registrasi berhasil! Silakan masuk.
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <input type="hidden" name="login_role" id="login_role" value="user">
                
                <div class="login-tabs">
                    <button type="button" id="tab-user" class="tab-btn active" onclick="setLoginRole('user')">Pasien</button>
                    <button type="button" id="tab-dokter" class="tab-btn" onclick="setLoginRole('dokter')">Dokter</button>
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="text" name="username" placeholder="Username" required autocomplete="username">
                        <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="password" name="password" placeholder="Password" required autocomplete="current-password">
                        <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                </div>

                <button type="submit" class="btn-submit" style="width: 100%;">Masuk Sekarang</button>
            </form>

            <div class="divider"><span>atau</span></div>

            <div class="footer-links">
                Belum punya akun? <a href="register.php">Daftar Sekarang</a>
            </div>
        </div>
    </div>

    <script>
        function setLoginRole(role) {
            document.getElementById('login_role').value = role;
            
            const tabUser = document.getElementById('tab-user');
            const tabDokter = document.getElementById('tab-dokter');
            
            if (role === 'user') {
                tabUser.classList.add('active');
                tabDokter.classList.remove('active');
            } else {
                tabDokter.classList.add('active');
                tabUser.classList.remove('active');
            }
        }
    </script>
</body>
</html>
