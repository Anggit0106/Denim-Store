
<?php
// ==========================================
// KATALOG PRODUK DENIM STORE
// ==========================================

// Mengambil kata pencarian
$keyword = trim($_GET['cari'] ?? '');

// Mengambil produk aktif
$sql = "SELECT *
        FROM products
        WHERE status = 'aktif'";

// Filter pencarian
if ($keyword !== '') {
    $keyword_sql = addslashes($keyword);

    $sql .= " AND (
        nama_produk LIKE '%$keyword_sql%'
        OR deskripsi LIKE '%$keyword_sql%'
        OR warna LIKE '%$keyword_sql%'
    )";
}

// Mengurutkan produk terbaru
$sql .= " ORDER BY id DESC";

// Menjalankan query database
$data_produk = $db->sql($sql);

// Memastikan hasil berupa array
if (!is_array($data_produk)) {
    $data_produk = [];
}
?>

<div class="container-fluid">

    <!-- HEADER KATALOG -->
    <div class="card card-primary card-outline">

        <div class="card-header">
            <h3 class="card-title fw-bold">
                <i class="bi bi-shop"></i>
                Katalog Produk Denim
            </h3>
        </div>

        <div class="card-body">

            <!-- FORM PENCARIAN -->
            <form method="GET" action="index.php" class="mb-4">

                <input type="hidden" name="page" value="produk">

                <div class="input-group">

                    <input
                        type="text"
                        name="cari"
                        class="form-control"
                        placeholder="Cari produk denim..."
                        value="<?php echo htmlspecialchars($keyword); ?>"
                    >

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                        Cari
                    </button>

                    <?php if ($keyword !== '') { ?>
                        <a
                            href="index.php?page=produk"
                            class="btn btn-secondary"
                        >
                            Reset
                        </a>
                    <?php } ?>

                </div>

            </form>

            <!-- JUMLAH PRODUK -->
            <p class="text-secondary">
                Menampilkan <?php echo count($data_produk); ?> produk
            </p>

            <!-- DAFTAR PRODUK -->
            <div class="row">

                <?php if (!empty($data_produk)) { ?>

                    <?php foreach ($data_produk as $produk) { ?>

                        <?php
                        // Mengambil nama gambar dari database
                        $nama_gambar = trim($produk['gambar'] ?? '');

                        // Lokasi folder gambar
                        $folder_gambar = __DIR__ . "/../uploads/produk/";

                        // Lokasi lengkap gambar
                        $path_gambar = $folder_gambar . $nama_gambar;

                        // Memeriksa keberadaan gambar
                        if (
                            $nama_gambar !== '' &&
                            is_file($path_gambar)
                        ) {
                            $url_gambar = "../uploads/produk/" . rawurlencode($nama_gambar);
                        } else {
                            $url_gambar = "https://placehold.co/600x600?text=Foto+Tidak+Tersedia";
                        }
                        ?>

                        <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">

                            <div class="card h-100 shadow-sm">

                                <!-- GAMBAR PRODUK -->
                                <div
                                    class="d-flex align-items-center justify-content-center"
                                    style="
                                        height: 240px;
                                        background-color: #f8f9fa;
                                        overflow: hidden;
                                    "
                                >

                                    <img
                                        src="<?php echo htmlspecialchars($url_gambar); ?>"
                                        alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>"
                                        style="
                                            width: 100%;
                                            height: 100%;
                                            object-fit: contain;
                                            padding: 10px;
                                        "
                                    >

                                </div>

                                <!-- INFORMASI PRODUK -->
                                <div class="card-body d-flex flex-column">

                                    <!-- NAMA PRODUK -->
                                    <h5 class="fw-bold">
                                        <?php echo htmlspecialchars($produk['nama_produk']); ?>
                                    </h5>

                                    <!-- DESKRIPSI -->
                                    <p class="text-secondary mb-2">
                                        <?php echo htmlspecialchars($produk['deskripsi'] ?? ''); ?>
                                    </p>

                                    <!-- WARNA -->
                                    <p class="text-secondary mb-2">
                                        <i class="bi bi-palette"></i>
                                        <?php echo htmlspecialchars($produk['warna'] ?? '-'); ?>
                                    </p>

                                    <!-- UKURAN -->
                                    <p class="text-secondary mb-2">
                                        <i class="bi bi-rulers"></i>
                                        Ukuran:
                                        <?php echo htmlspecialchars($produk['ukuran'] ?? '-'); ?>
                                    </p>

                                    <!-- HARGA -->
                                    <h5 class="text-primary fw-bold">
                                        Rp
                                        <?php echo number_format(
                                            (float)$produk['harga'],
                                            0,
                                            ',',
                                            '.'
                                        ); ?>
                                    </h5>

                                    <!-- STOK -->
                                    <p class="mb-3">

                                        <?php if ((int)$produk['stok'] > 0) { ?>

                                            <span class="badge bg-success">
                                                Stok:
                                                <?php echo (int)$produk['stok']; ?>
                                            </span>

                                        <?php } else { ?>

                                            <span class="badge bg-danger">
                                                Stok Habis
                                            </span>

                                        <?php } ?>

                                    </p>

                                    <!-- TOMBOL DETAIL -->
                                    <a
                                        href="index.php?page=produk-detail&id=<?php echo (int)$produk['id']; ?>"
                                        class="btn btn-primary w-100 mt-auto"
                                    >
                                        <i class="bi bi-eye"></i>
                                        Lihat Detail
                                    </a>

                                </div>

                            </div>

                        </div>

                    <?php } ?>

                <?php } else { ?>

                    <!-- JIKA PRODUK KOSONG -->
                    <div class="col-12">

                        <div class="alert alert-warning text-center">

                            <i class="bi bi-exclamation-circle fs-3"></i>

                            <h5 class="mt-2">
                                Produk Tidak Ditemukan
                            </h5>

                            <p class="mb-0">
                                Belum ada produk aktif yang tersedia
                                atau produk tidak ditemukan berdasarkan pencarian.
                            </p>

                        </div>

                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

</div>
