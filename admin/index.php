
<?php
session_start();
// error_reporting(0);

// Memeriksa login admin
if (!isset($_SESSION['admin'])) {
    header("location: ../");
    exit;
}

// Memanggil konfigurasi database
require_once '../config.php';

// Membuat objek database
$db = new Database();

$page = $_GET['page'] ?? 'dashboard';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin | DENIM STORE</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">
    <link rel="stylesheet" href="../assets/css/style.css">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- NAVBAR -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link"
                       data-lte-toggle="sidebar"
                       href="#">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link">
                        Halo, <?php echo htmlspecialchars($_SESSION['nama']); ?>
                    </span>
                </li>
            </ul>

        </div>
    </nav>

    <!-- SIDEBAR -->
    <aside class="app-sidebar bg-dark shadow"
           data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="index.php" class="brand-link">
                <span class="brand-text fw-light">
                    DENIM STORE
                </span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">

                <ul class="nav sidebar-menu flex-column">

                    <li class="nav-item">
                        <a href="index.php?page=dashboard"
                           class="nav-link">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=produk"
                           class="nav-link">
                            <i class="nav-icon bi bi-box-seam"></i>
                            <p>Data Produk</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=pesanan"
                           class="nav-link">
                            <i class="nav-icon bi bi-cart-check"></i>
                            <p>Data Pesanan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=pelanggan"
                           class="nav-link">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Data Pelanggan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link">
                            <i class="nav-icon bi bi-box-arrow-right"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <!-- CONTENT -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3>Admin DENIM STORE</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <?php
                require_once 'route.php';
                ?>

            </div>
        </div>

    </main>

    <footer class="app-footer">
        <strong>DENIM STORE</strong>
        - Sistem Informasi Penjualan Fashion Denim.
    </footer>

</div>

<script src="../assets/js/adminlte.js"></script>
<script src="../assets/js/script.js"></script>

</body>
</html>
