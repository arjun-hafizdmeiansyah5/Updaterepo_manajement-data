<?php
session_start();
include 'koneksi.php';
$message = "";

if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password']; // Password plain text dari input user

    // 1. Cari user berdasarkan username saja
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($query);

    // 2. Jika user ditemukan, baru verifikasi password-nya
    if($user){
        // Menggunakan password_verify untuk mengecek hash
        if(password_verify($password, $user['password'])){
            $_SESSION['login'] = true;
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] == 'admin'){
                header("Location: dashboard_admin.php");
            } else {
                header("Location: dashboard_user.php");
            }
            exit;
        } else {
            // Jika password salah
            $message = "Username atau password salah.";
        }
    } else {
        // Jika username tidak ditemukan
        $message = "Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Login | Alumni Hub</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --primary-red: #991b1b;
            --dark-red: #7f1d1d;
            --soft-red: #fef2f2;
            --bg-gradient: radial-gradient(circle at top left, #7f1d1d 0%, #450a0a 100%);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-gradient);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
        }

        .glass-overlay {
            position: absolute;
            width: 100%;
            height: 100%;
            background: url('https://www.transparenttextures.com/patterns/carbon-fibre.pattern');
            opacity: 0.05;
            z-index: -1;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.98);
            padding: 3rem 2.5rem;
            border-radius: 40px;
            box-shadow: 0 40px 100px -20px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 420px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.4);
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .logo-container {
            margin-bottom: 1.5rem;
        }

        .my-custom-logo {
            width: 110px; /* Ukuran diperkecil agar proporsional */
            height: auto;
            filter: drop-shadow(0 10px 15px rgba(0, 0, 0, 0.1));
        }

        .login-card h2 {
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 0.3rem;
            letter-spacing: -1px;
        }

        .subtitle {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 2rem;
        }

        .form-floating > .form-control {
            border-radius: 16px;
            border: 2px solid #f1f5f9;
            background-color: #f8fafc;
        }

        .form-floating > .form-control:focus {
            border-color: var(--primary-red);
            box-shadow: 0 0 0 4px rgba(153, 27, 27, 0.1);
        }

        .btn-login {
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--dark-red) 100%);
            color: white;
            border: none;
            border-radius: 16px;
            padding: 14px;
            font-weight: 700;
            width: 100%;
            transition: all 0.3s;
            box-shadow: 0 10px 20px -5px rgba(153, 27, 27, 0.4);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            filter: brightness(1.1);
        }

.alert-custom {
    background-color: #fef2f2; /* Merah sangat muda */
    color: #991b1b; /* Merah Ruby tua */
    padding: 12px 16px;
    border-radius: 14px;
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    border-left: 4px solid #991b1b; /* Garis aksen di kiri */
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes slideDown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

        .reg-link {
            color: var(--primary-red);
            text-decoration: none;
            font-weight: 700;
        }
    </style>
</head>
<body>

    <div class="glass-overlay"></div>

    <div class="login-card">
        <div class="logo-container">
            <img src="logo2.png" alt="Logo" class="my-custom-logo">
        </div>

        <h2>Selamat Datang</h2>
        <p class="subtitle">Masuk ke Sistem Informasi Alumni</p>

            <?php if (!empty($message)): ?>
            <div class="alert-custom alert-danger">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="form-floating mb-3">
                <input type="text" name="username" class="form-control" id="userInput" placeholder="Username" required>
                <label for="userInput">Username</label>
            </div>
            
            <div class="form-floating mb-4">
                <input type="password" name="password" class="form-control" id="passInput" placeholder="Password" required>
                <label for="passInput">Password</label>
            </div>

            <button type="submit" name="login" class="btn-login">
                Login Sekarang
            </button>
        </form>

        <div class="mt-4">
            <p class="mb-1 small text-muted">Belum terdaftar sebagai anggota?</p>
            <a href="registrasi.php" class="reg-link">Buat Akun Alumni Baru</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
