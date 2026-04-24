<?php
// 1. CEK SESSION (HANYA DI PALING ATAS)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'koneksi.php';

// Proteksi login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Logika Simpan
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $angkatan = mysqli_real_escape_string($koneksi, $_POST['angkatan']);
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);

    $query = "INSERT INTO alumni (nama, angkatan, jurusan) VALUES ('$nama', '$angkatan', '$jurusan')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: dashboard_" . $_SESSION['role'] . ".php");
        exit;
    } else {
        $error = "Gagal: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Alumni | Ruby Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            background: radial-gradient(circle at top left, #7f1d1d 0%, #2d0606 100%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
        }
        .form-card {
            background: rgba(255, 255, 255, 0.98);
            padding: 2.5rem; border-radius: 35px; width: 100%; max-width: 450px;
            box-shadow: 0 50px 100px rgba(0,0,0,0.5);
        }
        .btn-ruby {
            background: linear-gradient(135deg, #991b1b, #7f1d1d);
            color: white; border: none; border-radius: 15px; padding: 12px; font-weight: 700; width: 100%;
        }
    </style>
</head>
<body>

    <div class="form-card">
        <h3 class="text-center fw-bold mb-4">Input Data Alumni</h3>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger py-2" style="font-size: 0.8rem;"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control shadow-none" style="border-radius: 12px;" required>
            </div>
            <div class="row mb-4">
                <div class="col-5">
                    <label class="form-label small fw-bold">Angkatan</label>
                    <input type="number" name="angkatan" class="form-control shadow-none" style="border-radius: 12px;" required>
                </div>
                <div class="col-7">
                    <label class="form-label small fw-bold">Jurusan</label>
                    <select name="jurusan" class="form-select shadow-none" style="border-radius: 12px;" required>
                        <option value="Rekayasa Perangkat Lunak">RPL</option>
                        <option value="Teknik Komputer Dan Jaringan">TKJ</option>
                        <option value="ANIMASI">ANIMASI</option>
                    </select>
                </div>
            </div>
            <button type="submit" name="simpan" class="btn-ruby">Simpan Data</button>
            <div class="text-center mt-3">
                <a href="dashboard_<?= $_SESSION['role'] ?>.php" class="text-muted small text-decoration-none">Batal dan Kembali</a>
            </div>
        </form>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>