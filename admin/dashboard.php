
<?php

// Menghitung jumlah produk
$data_produk = $db->sql(
    "SELECT COUNT(*) AS total FROM products"
);

// Menghitung jumlah pelanggan
$data_pelanggan = $db->sql(
    "SELECT COUNT(*) AS total FROM users WHERE role='pelanggan'"
);

// Menghitung jumlah pesanan
$data_pesanan = $db->sql(
    "SELECT COUNT(*) AS total FROM orders"
);

$total_produk = $data_produk[0]['total'] ?? 0;
$total_pelanggan = $data_pelanggan[0]['total'] ?? 0;
$total_pesanan = $data_pesanan[0]['total'] ?? 0;

?>

<div class="row">

    <!-- TOTAL PRODUK -->
    <div class="col-lg-4 col-12">
        <div class="small-box text-bg-primary">

            <div class="inner">
                <h3><?php echo $total_produk; ?></h3>
                <p>Total Produk</p>
            </div>

            <i class="small-box-icon bi bi-box-seam"></i>

            <a href="index.php?page=produk"
               class="small-box-footer">
                Lihat Produk
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>
    </div>

    <!-- TOTAL PELANGGAN -->
    <div class="col-lg-4 col-12">
        <div class="small-box text-bg-success">

            <div class="inner">
                <h3><?php echo $total_pelanggan; ?></h3>
                <p>Total Pelanggan</p>
            </div>

            <i class="small-box-icon bi bi-people"></i>

            <a href="index.php?page=pelanggan"
               class="small-box-footer">
                Lihat Pelanggan
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>
    </div>

    <!-- TOTAL PESANAN -->
    <div class="col-lg-4 col-12">
        <div class="small-box text-bg-warning">

            <div class="inner">
                <h3><?php echo $total_pesanan; ?></h3>
                <p>Total Pesanan</p>
            </div>

            <i class="small-box-icon bi bi-cart-check"></i>

            <a href="index.php?page=pesanan"
               class="small-box-footer">
                Lihat Pesanan
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>
    </div>

</div>

<!-- INFORMASI DASHBOARD -->
<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            Selamat Datang di DENIM STORE
        </h3>
    </div>

    <div class="card-body">

        <h5>
            Halo, <?php echo htmlspecialchars($_SESSION['nama']); ?>!
        </h5>

        

    </div>

</div>
