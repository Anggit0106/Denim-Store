
<?php
session_start();

// Memeriksa login pelanggan
if (!isset($_SESSION['pelanggan'])) {
    header("Location: ../");
    exit;
}

// Memanggil konfigurasi database
require_once "../config.php";

// Membuat objek database
$db = new Database();

// Menentukan halaman
$page = $_GET['page'] ?? 'dashboard';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pelanggan | DENIM STORE</title>

    <!-- ADMINLTE CSS -->
    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <!-- BOOTSTRAP ICONS -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- CUSTOM CSS (DIPANGGIL SETELAH ADMINLTE) -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <!-- MEMAKSA WARNA TEKS KONTEN MENJADI HITAM -->
    <style>
        .app-main,
        .app-main h1,
        .app-main h2,
        .app-main h3,
        .app-main h4,
        .app-main h5,
        .app-main p,
        .app-main .card-title,
        .app-main .table,
        .app-main .table th,
        .app-main .table td {
            color: #000000 !important;
        }

        .app-main .table thead th {
            background-color: #f4f6f9 !important;
            font-weight: bold;
        }

        .app-main .table td {
            vertical-align: middle;
        }
    </style>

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
    Halo, <?php echo htmlspecialchars($_SESSION['nama'] ?? 'Pelanggan'); ?>
</span>
                    </li>

                </ul>

            </div>

        </nav>


        <!-- SIDEBAR -->
        <aside class="app-sidebar bg-dark shadow"
               data-bs-theme="dark">

            <!-- LOGO -->
            <div class="sidebar-brand">

                <a href="index.php"
                   class="brand-link">

                    <span class="brand-text fw-light">
                        DENIM STORE
                    </span>

                </a>

            </div>


            <!-- MENU SIDEBAR -->
            <div class="sidebar-wrapper">

                <nav class="mt-2">

                    <ul class="nav sidebar-menu flex-column">

                        <!-- DASHBOARD -->
                        <li class="nav-item">

                            <a href="index.php?page=dashboard"
                               class="nav-link">

                                <i class="nav-icon bi bi-speedometer2"></i>

                                <p>Dashboard</p>

                            </a>

                        </li>


                        <!-- KATALOG PRODUK -->
                        <li class="nav-item">

                            <a href="index.php?page=produk"
                               class="nav-link">

                                <i class="nav-icon bi bi-box-seam"></i>

                                <p>Katalog Produk</p>

                            </a>

                        </li>


                        <!-- PESANAN SAYA -->
                        <li class="nav-item">

                            <a href="index.php?page=pesanan-saya"
                               class="nav-link">

                                <i class="nav-icon bi bi-cart-check"></i>

                                <p>Pesanan Saya</p>

                            </a>

                        </li>


                        <!-- LOGOUT -->
                        <li class="nav-item">

                            <a href="../logout.php"
                               class="nav-link">

                                <i class="nav-icon bi bi-box-arrow-right"></i>

                                <p>Logout</p>

                            </a>

                        </li>

                    </ul>

                </nav>

            </div>

        </aside>


        <!-- KONTEN UTAMA -->
        <main class="app-main">

            <!-- HEADER KONTEN -->
            <div class="app-content-header">

                <div class="container-fluid">

                    <h3 style="color: #000000 !important;">
                        DENIM STORE
                    </h3>

                </div>

            </div>


            <!-- ISI KONTEN -->
            <div class="app-content">

                <div class="container-fluid">

                    <?php
                    // Memanggil halaman berdasarkan menu
                    require_once "route.php";
                    ?>

                </div>

            </div>

        </main>


        <!-- FOOTER -->
        <footer class="app-footer">

            <strong>DENIM STORE</strong>
            - Sistem Informasi Penjualan Fashion Denim.

        </footer>

    </div>


    <!-- ADMINLTE JAVASCRIPT -->
    <script src="../assets/js/adminlte.js"></script>

    <!-- CUSTOM JAVASCRIPT -->
    <script src="../assets/js/script.js"></script>

</body>

</html>
