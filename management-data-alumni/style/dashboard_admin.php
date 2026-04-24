<?php
session_start();
include 'koneksi.php';

// Proteksi Halaman
if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Management Alumni</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            /* Tema Merah Elegant */
            --primary: #991b1b; 
            --primary-hover: #7f1d1d;
            --primary-light: #fef2f2;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-page: #fffafb;
        }

        html, body {
            height: 100%;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-page);
            color: var(--text-dark);
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        .main-container {
            padding: 2.5rem 0;
            flex: 1 0 auto;
        }

        /* --- NAVBAR CUSTOM --- */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 2px solid var(--primary-light);
            padding: 0.75rem 0;
            flex-shrink: 0;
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
            border-bottom: 1px solid #f8fafc;
        }

        /* Button & Action Styling */
        .btn-tambah { 
            background: var(--primary); 
            color: white; 
            border: none; 
            border-radius: 12px; 
            padding: 0.6rem 1.4rem; 
            font-weight: 700; 
            transition: 0.3s; 
        }
        
        .btn-tambah:hover { 
            background: var(--primary-hover); 
            transform: translateY(-2px); 
            color: white; 
        }

        .btn-action {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            transition: 0.2s;
            text-decoration: none;
        }

        .btn-edit { 
            background: #f1f5f9; 
            color: #475569; 
        }
        
        .btn-edit:hover { 
            background: #e2e8f0; 
            color: var(--text-dark); 
        }

        .btn-delete { 
            background: #fee2e2; 
            color: #dc2626; 
            margin-left: 5px; 
        }
        
        .btn-delete:hover { 
            background: #fecaca; 
        }

        .badge-angkatan { 
            background: var(--primary-light); 
            color: var(--primary); 
            padding: 5px 12px; 
            border-radius: 8px; 
            font-weight: 700; 
            font-size: 0.8rem; 
        }

        /* --- FOOTER --- */
        footer {
            flex-shrink: 0;
            background: white;
            border-top: 1px solid #fee2e2;
            padding: 1.5rem 0;
            color: var(--text-muted);
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <div class="rounded-3 p-1 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background-color: var(--primary);">
                <i data-lucide="graduation-cap" class="text-white" style="width: 20px;"></i>
            </div>
            <span>AlumniSystem</span>
        </a>

        <div class="ms-auto dropdown">
            <div class="d-flex align-items-center gap-3" data-bs-toggle="dropdown" style="cursor: pointer;">
                <div class="text-end d-none d-sm-block">
                    <p class="mb-0 fw-bold small text-dark"><?= $_SESSION['username']; ?></p>
                    <p class="mb-0 text-danger" style="font-size: 11px; font-weight: 600;">Admin Section</p>
                </div>
                <div class="avatar-box shadow-sm">
                    <?= strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                </div>
            </div>
            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3 p-2" style="border-radius: 12px; min-width: 200px;">
                <li class="px-3 py-2">
                    <p class="mb-0 small fw-bold">Status Login</p>
                    <p class="mb-0 text-muted small">Full System Access</p>
                </li>
                <li><hr class="dropdown-divider opacity-50"></li>
                <li><a class="dropdown-item rounded-3 text-danger fw-bold" href="logout.php">
                    <i data-lucide="log-out" class="me-2 size-16"></i> Logout
                </a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container main-container">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold mb-1 text-dark">Daftar Alumni</h3>
            <p class="text-muted mb-0 small">Kelola dan pantau data alumni sekolah Anda.</p>
        </div>
        <a href="tambah.php" class="btn btn-tambah shadow-sm d-flex align-items-center">
            <i data-lucide="plus" class="me-2" style="width: 18px;"></i> Tambah Data
        </a>
    </div>

    <div class="dashboard-card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="text-center" width="80">No</th>
                        <th>Informasi Alumni</th>
                        <th>Angkatan</th>
                        <th>Jurusan</th>
                        <th class="text-center" width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($koneksi, "SELECT * FROM alumni");
                    while($d = mysqli_fetch_array($data)){
                    ?>
                    <tr>
                        <td class="text-center text-muted fw-bold"><?= $no++ ?></td>
                        <td>
                            <div class="fw-bold text-dark"><?= htmlspecialchars($d['nama']) ?></div>
                        </td>
                        <td><span class="badge-angkatan"><?= $d['angkatan'] ?></span></td>
                        <td class="fw-medium text-dark"><?= $d['jurusan'] ?></td>
                        <td class="text-center">
                            <a class="btn-action btn-edit" href="edit.php?id=<?= $d['id_alumni'] ?>" title="Edit Data">
                                <i data-lucide="edit-3" style="width: 16px;"></i>
                            </a>
                            <a class="btn-action btn-delete" href="delete.php?id=<?= $d['id_alumni'] ?>" onclick="return confirm('Hapus data alumni ini?')" title="Hapus Data">
                                <i data-lucide="trash-2" style="width: 16px;"></i>
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<footer>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                &copy; <?= date('Y') ?> <span class="text-dark fw-bold">ArjunHafizdMeiasnya</span>
            </div>
            <div class="col-md-6 text-center text-md-end">
                Management Data <span class="text-danger fw-bold">Alumni Admin</span>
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