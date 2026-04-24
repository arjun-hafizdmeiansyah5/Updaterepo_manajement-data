<?php
session_start();
include 'koneksi.php';

// Proteksi Halaman
if(!isset($_SESSION['login']) || $_SESSION['role'] != 'user'){
    header("Location: login.php");
    exit;
}

// Fitur Search
$keyword = "";
if(isset($_POST['cari'])){
    $keyword = mysqli_real_escape_string($koneksi, $_POST['keyword']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User | Management Alumni</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            /* Tema Merah Elegant */
            --primary: #991b1b; /* Red Dark / Ruby */
            --primary-hover: #7f1d1d;
            --primary-light: #fef2f2;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-page: #fffafb; /* Hint of red in background */
        }

        html, body { height: 100%; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-page);
            color: var(--text-dark);
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        .main-container {
            flex: 1 0 auto;
            padding: 2.5rem 0;
        }

        /* Navbar Styling */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 2px solid var(--primary-light);
            padding: 0.75rem 0;
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary) !important;
            letter-spacing: -0.5px;
        }

        .avatar-box {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        /* Search Bar Styling */
        .search-wrapper {
            position: relative;
            max-width: 400px;
            width: 100%;
        }

        .search-input {
            border-radius: 12px;
            border: 2px solid #f1f5f9;
            padding: 0.6rem 1rem 0.6rem 2.8rem;
            font-size: 0.9rem;
            transition: 0.3s;
            background: white;
        }

        .search-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(153, 27, 27, 0.1);
            outline: none;
        }

        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        /* Card & Table Styling */
        .dashboard-card {
            background: white;
            border: 1px solid #f1f5f9;
            border-radius: 24px;
            box-shadow: 0 10px 30px -10px rgba(153, 27, 27, 0.05);
            overflow: hidden;
        }

        .table thead th {
            background: #fff5f5;
            padding: 1.1rem 1.5rem;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            color: var(--primary);
            border-bottom: 1px solid #fee2e2;
        }

        .table tbody td {
            padding: 1.2rem 1.5rem;
            vertical-align: middle;
        }

        .badge-angkatan {
            background: var(--primary-light);
            color: var(--primary);
            padding: 5px 12px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.8rem;
        }

        footer {
            background: white;
            border-top: 1px solid #fee2e2;
            padding: 1.5rem 0;
            color: var(--text-muted);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <div class="bg-danger rounded-3 p-1 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background-color: var(--primary) !important;">
                <i data-lucide="graduation-cap" class="text-white" style="width: 20px;"></i>
            </div>
            <span>AlumniSystem</span>
        </a>

        <div class="ms-auto dropdown">
            <div class="d-flex align-items-center gap-3" data-bs-toggle="dropdown" style="cursor: pointer;">
                <div class="text-end d-none d-sm-block">
                    <p class="mb-0 fw-bold small text-dark"><?= $_SESSION['username']; ?></p>
                    <p class="mb-0 text-danger" style="font-size: 11px; font-weight: 600;">Member Portal</p>
                </div>
                <div class="avatar-box shadow-sm">
                    <?= strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                </div>
            </div>
            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3 p-2" style="border-radius: 12px;">
                <li><a class="dropdown-item rounded-3 text-danger fw-bold" href="logout.php">
                    <i data-lucide="log-out" class="me-2 size-16"></i> Logout
                </a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container main-container">
    <div class="row align-items-center mb-4">
        <div class="col-md-6 mb-3 mb-md-0">
            <h3 class="fw-bold mb-1 text-dark">Eksplorasi Alumni</h3>
            <p class="text-muted mb-0 small">Temukan relasi dan teman lama Anda di sini.</p>
        </div>
        <div class="col-md-6 d-flex justify-content-md-end">
            <form action="" method="POST" class="search-wrapper">
                <i data-lucide="search" class="search-icon" size="18"></i>
                <input type="text" name="keyword" class="form-control search-input" placeholder="Cari nama atau jurusan..." value="<?= $keyword ?>">
                <button type="submit" name="cari" class="d-none"></button>
            </form>
        </div>
    </div>

    <div class="dashboard-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="text-center" width="80">#</th>
                        <th>NAMA LENGKAP</th>
                        <th>ANGKATAN</th>
                        <th>JURUSAN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    // Logika Query dengan Fitur Pencarian
                    $query = "SELECT * FROM alumni";
                    if($keyword != ""){
                        $query = "SELECT * FROM alumni WHERE nama LIKE '%$keyword%' OR jurusan LIKE '%$keyword%' OR angkatan LIKE '%$keyword%'";
                    }
                    
                    $data = mysqli_query($koneksi, $query);
                    
                    if(mysqli_num_rows($data) > 0){
                        while($d = mysqli_fetch_array($data)){
                    ?>
                    <tr>
                        <td class="text-center text-muted fw-bold"><?= $no++ ?></td>
                        <td>
                            <div class="fw-bold text-dark"><?= htmlspecialchars($d['nama']) ?></div>
                            <div class="text-muted small">Alumni Terverifikasi</div>
                        </td>
                        <td><span class="badge-angkatan"><?= $d['angkatan'] ?></span></td>
                        <td class="fw-600"><?= $d['jurusan'] ?></td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-center py-5 text-muted'>Data tidak ditemukan...</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<footer>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                &copy; <?= date('Y') ?> <span class="text-dark fw-bold">ArjunHafizdMeiansnya</span>
            </div>
            <div class="col-md-6 text-center text-md-end text-muted">
                Developed for <span class="text-danger fw-bold">Management Data Alumni</span>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    lucide.createIcons();
</script>
</body>
</html>