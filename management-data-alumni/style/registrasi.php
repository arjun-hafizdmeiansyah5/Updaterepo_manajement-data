<?php
include 'koneksi.php';

$message = '';
$type = '';

if(isset($_POST['register'])){
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $angkatan = mysqli_real_escape_string($koneksi, $_POST['angkatan']);
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    // Keamanan: Hash password sebelum disimpan ke database
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 

    // 1. Cek apakah username sudah dipakai
    $cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    
    if(mysqli_num_rows($cek_user) == 0){
        // 2. Insert ke tabel ALUMNI
        $query_alumni = "INSERT INTO alumni (nama, angkatan, jurusan) VALUES ('$nama', '$angkatan', '$jurusan')";
        
        if(mysqli_query($koneksi, $query_alumni)){
            $id_alumni_baru = mysqli_insert_id($koneksi);
            
            // 3. Insert ke tabel USERS (user_id akan otomatis karena AUTO_INCREMENT)
            $query_user = "INSERT INTO users (username, password, role, id_alumni) 
                           VALUES ('$username', '$password', 'user', '$id_alumni_baru')";
            
            if(mysqli_query($koneksi, $query_user)){
                $message = "Berhasil mendaftar! Silakan login untuk masuk.";
                $type = "success";
            } else {
                $message = "Gagal membuat akun login.";
                $type = "danger";
            }
        }
    } else {
        $message = "Username sudah digunakan, cari yang lain!";
        $type = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Alumni | Alumni Hub</title>
    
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .glass-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: url('https://www.transparenttextures.com/patterns/carbon-fibre.pattern');
            opacity: 0.05;
            z-index: -1;
        }

        .reg-card {
            background: rgba(255, 255, 255, 0.98);
            /* UKURAN DIPERSET: Padding dikurangi agar tidak terlalu tinggi */
            padding: 2rem 2.5rem; 
            border-radius: 40px;
            box-shadow: 0 40px 100px -20px rgba(0, 0, 0, 0.5);
            width: 100%;
            /* UKURAN DIPERSET: Lebar dikurangi dari 550px ke 480px */
            max-width: 480px; 
            border: 1px solid rgba(255, 255, 255, 0.4);
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo-container { margin-bottom: 1rem; text-align: center; }
        .my-custom-logo { width: 65px; height: auto; filter: drop-shadow(0 10px 15px rgba(0, 0, 0, 0.1)); }

        h2 { font-weight: 800; color: #1a1a1a; letter-spacing: -1px; text-align: center; font-size: 1.5rem; margin-bottom: 0.2rem; }
        .subtitle { color: #64748b; font-size: 0.8rem; margin-bottom: 1.5rem; text-align: center; }

        .form-floating > .form-control, .form-select {
            border-radius: 16px;
            border: 2px solid #f1f5f9;
            background-color: #f8fafc;
            font-weight: 600;
            height: 3.2rem; /* Input sedikit lebih ramping */
        }

        .form-floating > label {
            padding: 0.8rem 1rem;
            font-size: 0.85rem;
        }

        .form-floating > .form-control:focus, .form-select:focus {
            border-color: var(--primary-red);
            box-shadow: 0 0 0 4px rgba(153, 27, 27, 0.1);
            background-color: #fff;
        }

        .btn-reg {
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--dark-red) 100%);
            color: white;
            border: none;
            border-radius: 16px;
            padding: 12px;
            font-weight: 700;
            width: 100%;
            margin-top: 0.5rem;
            transition: all 0.3s;
            box-shadow: 0 10px 20px -5px rgba(153, 27, 27, 0.4);
        }

        .btn-reg:hover {
            transform: translateY(-2px);
            filter: brightness(1.1);
            box-shadow: 0 15px 25px -5px rgba(153, 27, 27, 0.5);
        }

        .alert { border-radius: 15px; font-weight: 600; border: none; padding: 10px; font-size: 0.85rem; }
        .reg-link { color: var(--primary-red); text-decoration: none; font-weight: 700; }
        .section-title { font-size: 0.65rem; font-weight: 800; color: #94a3b8; letter-spacing: 1.5px; margin-bottom: 8px; display: block; }
        
        /* Merapatkan margin bawah */
        .mb-3 { margin-bottom: 0.6rem !important; }
        .mb-4 { margin-bottom: 1rem !important; }
    </style>
</head>
<body>

    <div class="glass-overlay"></div>

    <div class="reg-card">
        <div class="logo-container">
            <img src="logo2.png" alt="Logo" class="my-custom-logo">
        </div>

        <h2>Daftar Akun</h2>
        <p class="subtitle">Lengkapi data diri untuk mendaftar</p>

        <?php if($message): ?>
            <div class="alert alert-<?= $type ?> alert-dismissible fade show" role="alert">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <span class="section-title">DATA PRIBADI</span>
            <div class="form-floating mb-3">
                <input type="text" name="nama" class="form-control" id="nameInput" placeholder="Nama Lengkap" required>
                <label for="nameInput">Nama Lengkap</label>
            </div>

            <div class="row g-2"> <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <input type="number" name="angkatan" class="form-control" id="yearInput" placeholder="Tahun Lulus" required>
                        <label for="yearInput">Angkatan</label>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-floating">
                        <select name="jurusan" class="form-select" id="jurusanSelect" required>
                            <option value="Rekayasa Perangkat Lunak">RPL</option>
                            <option value="Teknik Komputer dan Jaringan">TKJ</option>
                            <option value="Animasi">ANIMASI</option>
                            <option value="Teknik jaringan Akses Telekomunikasi">TJAT</option>
                        </select>
                        <label for="jurusanSelect">Jurusan</label>
                    </div>
                </div>
            </div>

            <span class="section-title mt-2">AKSES AKUN</span>
            <div class="form-floating mb-3">
                <input type="text" name="username" class="form-control" id="userInput" placeholder="Username" required>
                <label for="userInput">Username Baru</label>
            </div>

            <div class="form-floating mb-4">
                <input type="password" name="password" class="form-control" id="passInput" placeholder="Password" required>
                <label for="passInput">Password Baru</label>
            </div>

            <button type="submit" name="register" class="btn-reg">
                Daftar Sekarang
            </button>
        </form>

        <div class="text-center mt-3">
            <p class="mb-0 small text-muted">Sudah memiliki akun? <a href="login.php" class="reg-link">Masuk</a></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>