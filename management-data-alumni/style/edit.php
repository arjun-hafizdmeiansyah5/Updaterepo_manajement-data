<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'koneksi.php';

// Proteksi: Hanya admin yang boleh edit
if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

// Ambil ID dari URL dan sanitasi
if (!isset($_GET['id'])) {
    header("Location: dashboard_admin.php");
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$query = mysqli_query($koneksi, "SELECT * FROM alumni WHERE id_alumni='$id'");
$d = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$d) {
    header("Location: dashboard_admin.php");
    exit;
}

if(isset($_POST['update'])){
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $angkatan = mysqli_real_escape_string($koneksi, $_POST['angkatan']);
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);

    mysqli_query($koneksi, "UPDATE alumni SET 
        nama='$nama', 
        angkatan='$angkatan', 
        jurusan='$jurusan' 
        WHERE id_alumni='$id'"
    );

    header("Location: dashboard_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Alumni | Alumni Hub</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --ruby-main: #991b1b;
            --ruby-dark: #450a0a;
            --bg-gradient: radial-gradient(circle at top left, #7f1d1d 0%, #2d0606 100%);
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

        body::before {
            content: "";
            position: absolute;
            width: 100%; height: 100%;
            background: url('https://www.transparenttextures.com/patterns/carbon-fibre.pattern');
            opacity: 0.1;
            z-index: -1;
        }

        .edit-card {
            background: rgba(255, 255, 255, 0.98);
            width: 100%;
            max-width: 480px;
            border-radius: 35px;
            box-shadow: 0 50px 100px -20px rgba(0, 0, 0, 0.6);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: slideIn 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        .edit-header {
            background: linear-gradient(135deg, var(--ruby-main) 0%, var(--ruby-dark) 100%);
            padding: 3rem 2rem;
            text-align: center;
            color: white;
            position: relative;
        }

        .icon-box {
            background: rgba(255, 255, 255, 0.15);
            width: 60px; height: 60px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .card-body {
            padding: 2.5rem 2rem;
        }

        .form-label {
            font-weight: 800;
            font-size: 0.65rem;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 10px;
        }

        .form-control, .form-select {
            border-radius: 16px;
            padding: 12px 18px;
            border: 2px solid #f1f5f9;
            background-color: #f8fafc;
            font-weight: 600;
            height: 3.5rem;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--ruby-main);
            background-color: #fff;
            box-shadow: 0 0 0 5px rgba(153, 27, 27, 0.08);
        }

        .btn-update {
            background: linear-gradient(135deg, var(--ruby-main) 0%, var(--ruby-dark) 100%);
            color: white;
            border: none;
            border-radius: 18px;
            padding: 16px;
            font-weight: 800;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.4s ease;
            box-shadow: 0 10px 25px -5px rgba(153, 27, 27, 0.4);
            margin-top: 10px;
        }

        .btn-update:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 30px -10px rgba(153, 27, 27, 0.5);
            filter: brightness(1.1);
            color: white;
        }

        .btn-cancel {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-cancel:hover {
            color: #ef4444;
        }
    </style>
</head>
<body>

<div class="edit-card">
    <div class="edit-header">
        <div class="icon-box">
            <i data-lucide="edit-3" color="white" size="28"></i>
        </div>
        <h3 class="fw-extrabold mb-1" style="letter-spacing: -1px;">Edit Data Alumni</h3>
        <p class="mb-0 small opacity-75 fw-medium">ID Reference: #<?= $d['id_alumni'] ?></p>
    </div>

    <div class="card-body">
        <form method="POST" autocomplete="off">
            
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($d['nama']) ?>" required>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-5">
                    <label class="form-label">Angkatan</label>
                    <input type="number" name="angkatan" class="form-control" value="<?= $d['angkatan'] ?>" required>
                </div>
                <div class="col-7">
                    <label class="form-label">Jurusan</label>
                    <select name="jurusan" class="form-select" required>
                        <option value="Rekayasa Perangkat Lunak" <?= $d['jurusan'] == "Rekayasa Perangkat Lunak" ? "selected" : "" ?>>RPL</option>
                        <option value="Teknik Komputer dan Jaringan" <?= $d['jurusan'] == "Teknik Komputer dan Jaringan" ? "selected" : "" ?>>TKJ</option>
                        <option value="Animasi" <?= $d['jurusan'] == "Animasi" ? "selected" : "" ?>>Animasi</option>
                        <option value="Teknik Jaringan Akses Telekomunikasi" <?= $d['jurusan'] == "Teknik Jaringan Akses Telekomunikasi" ? "selected" : "" ?>>TJAT</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" name="update" class="btn-update">
                     Simpan Perubahan
                </button>
                <a href="dashboard_admin.php" class="btn-cancel">
                     Batal dan Kembali
                </a>
            </div>

        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    lucide.createIcons();
</script>
</body>
</html>