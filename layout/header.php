
<?php
// Memulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config/app.php';

$nama_user = $_SESSION['nama'] ?? 'Admin';
$level_user = $_SESSION['level'] ?? 0;
$halaman = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($title ?? 'Dashboard'); ?> | CRUD PHP</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">

    <style>
        .main-sidebar {
            min-height: 100vh;
        }

        .user-panel .info a {
            color: #c2c7d0;
        }

        .nav-sidebar .nav-header {
            color: #a7abb1;
            font-size: 13px;
            padding: 15px 12px 8px;
        }

        .content-wrapper {
            background-color: #f4f6f9;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <!-- Logo -->
        <a href="index.php" class="brand-link">
            <img src="image/smk.png"
                 alt="Logo"
                 class="brand-image img-circle elevation-3"
                 style="opacity: .8">

            <span class="brand-text font-weight-light">CRUD PHP</span>
        </a>

        <div class="sidebar">

            <!-- Profil pengguna -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <i class="fas fa-user-circle fa-2x text-light"></i>
                </div>

                <div class="info">
                    <a href="#" class="d-block">
                        <?= htmlspecialchars($nama_user); ?>
                    </a>
                </div>
            </div>

            <!-- Daftar menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview"
                    role="menu">

                    <li class="nav-header">DAFTAR MENU</li>

                    <?php if ($level_user == 1 || $level_user == 2) : ?>
                    <li class="nav-item">
                        <a href="index.php"
                           class="nav-link <?= $halaman == 'index.php' ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-box"></i>
                            <p>Data Barang</p>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ($level_user == 1 || $level_user == 3) : ?>
                    <li class="nav-item">
                        <a href="siswa.php"
                           class="nav-link <?= $halaman == 'mahasiswa.php' ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Data Siswa</p>
                        </a>
                    </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <a href="akun.php"
                           class="nav-link <?= $halaman == 'akun.php' ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-user"></i>
                            <p>Data Akun</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="logout.php"
                           class="nav-link"
                           onclick="return confirm('Yakin ingin keluar?')">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Keluar</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
