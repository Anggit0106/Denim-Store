
<?php
// ==========================================
// DETAIL PRODUK DENIM STORE
// ==========================================

// Memeriksa ID produk
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo '<div class="alert alert-warning">
            Produk tidak ditemukan.
            <a href="index.php?page=produk">Kembali ke katalog</a>
          </div>';
    return;
}

$id_produk = (int) $_GET['id'];

// Mengambil data produk berdasarkan ID
$sql = "SELECT *
        FROM products
        WHERE id = $id_produk
        AND status = 'aktif'
        LIMIT 1";

$hasil_produk = $db->sql($sql);

// Memeriksa hasil query
if (!is_array($hasil_produk) || empty($hasil_produk)) {
    echo '<div class="alert alert-warning">
            Produk tidak ditemukan atau sudah tidak tersedia.
            <a href="index.php?page=produk">Kembali ke katalog</a>
          </div>';
    return;
}

$produk = $hasil_produk[0];

// Menentukan lokasi gambar
$nama_gambar = trim($produk['gambar'] ?? '');

$folder_gambar = __DIR__ . "/../uploads/produk/";

$path_gambar = $folder_gambar . $nama_gambar;

if ($nama_gambar !== '' && is_file($path_gambar)) {
    $url_gambar = "../uploads/produk/" . rawurlencode($nama_gambar);
} else {
    $url_gambar = "https://placehold.co/600x600?text=Foto+Tidak+Tersedia";
}
?>

<div class="container-fluid">

    <!-- JUDUL HALAMAN -->
    <div class="mb-3">
        <a href="index.php?page=produk" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Katalog
        </a>
    </div>

    <div class="card card-primary card-outline">

        <div class="card-header">
            <h3 class="card-title fw-bold">
                <i class="bi bi-box-seam"></i>
                Detail Produk
            </h3>
        </div>

        <div class="card-body">

            <div class="row">

                <!-- FOTO PRODUK -->
                <div class="col-lg-5 mb-4">

                    <div class="border rounded d-flex align-items-center justify-content-center"
                         style="
                            height: 400px;
                            background-color: #f8f9fa;
                            overflow: hidden;
                         ">

                        <img
                            src="<?php echo htmlspecialchars($url_gambar); ?>"
                            alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>"
                            style="
                                width: 100%;
                                height: 100%;
                                object-fit: contain;
                                padding: 15px;
                            "
                        >

                    </div>

                </div>

                <!-- INFORMASI PRODUK -->
                <div class="col-lg-7">

                    <h2 class="fw-bold">
                        <?php echo htmlspecialchars($produk['nama_produk']); ?>
                    </h2>

                    <p class="text-secondary">
                        <i class="bi bi-palette"></i>
                        Warna:
                        <?php echo htmlspecialchars($produk['warna'] ?? '-'); ?>
                    </p>

                    <hr>

                    <!-- HARGA -->
                    <h2 class="text-primary fw-bold">
                        Rp <?php echo number_format(
                            (float)$produk['harga'],
                            0,
                            ',',
                            '.'
                        ); ?>
                    </h2>

                    <hr>

                    <!-- DESKRIPSI -->
                    <h5 class="fw-bold">Deskripsi Produk</h5>

                    <p>
                        <?php echo nl2br(htmlspecialchars($produk['deskripsi'] ?? '-')); ?>
                    </p>

                    <hr>

                    <!-- UKURAN -->
                    <h5 class="fw-bold">Ukuran Tersedia</h5>

                    <p>
                        <?php echo htmlspecialchars($produk['ukuran'] ?? '-'); ?>
                    </p>

                    <!-- STOK -->
                    <h5 class="fw-bold">Ketersediaan Stok</h5>

                    <?php if ((int)$produk['stok'] > 0) { ?>

                        <span class="badge bg-success fs-6">
                            Tersedia - <?php echo (int)$produk['stok']; ?> pcs
                        </span>

                    <?php } else { ?>

                        <span class="badge bg-danger fs-6">
                            Stok Habis
                        </span>

                    <?php } ?>

                    <hr>

                    <!-- TOMBOL PEMBELIAN -->
                    <?php if ((int)$produk['stok'] > 0) { ?>

                        <a
                            href="index.php?page=checkout&id=<?php echo (int)$produk['id']; ?>"
                            class="btn btn-primary btn-lg"
                        >
                            <i class="bi bi-bag-check"></i>
                            Beli Sekarang
                        </a>

                    <?php } else { ?>

                        <button class="btn btn-secondary btn-lg" disabled>
                            Stok Habis
                        </button>

                    <?php } ?>

                    <a
                        href="index.php?page=produk"
                        class="btn btn-outline-secondary btn-lg"
                    >
                        Kembali
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>
