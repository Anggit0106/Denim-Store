
<?php
// ==========================================
// HALAMAN CHECKOUT DENIM STORE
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

// Mengambil data produk
$sql = "SELECT *
        FROM products
        WHERE id = $id_produk
        AND status = 'aktif'
        LIMIT 1";

$hasil_produk = $db->sql($sql);

if (!is_array($hasil_produk) || empty($hasil_produk)) {
    echo '<div class="alert alert-warning">
            Produk tidak ditemukan atau sudah tidak tersedia.
          </div>';
    return;
}

$produk = $hasil_produk[0];

// Memeriksa stok
if ((int)$produk['stok'] <= 0) {
    echo '<div class="alert alert-danger">
            Maaf, stok produk sedang habis.
            <a href="index.php?page=produk">Kembali ke katalog</a>
          </div>';
    return;
}

// Lokasi gambar
$nama_gambar = trim($produk['gambar'] ?? '');
$path_gambar = __DIR__ . "/../uploads/produk/" . $nama_gambar;

if ($nama_gambar !== '' && is_file($path_gambar)) {
    $url_gambar = "../uploads/produk/" . rawurlencode($nama_gambar);
} else {
    $url_gambar = "https://placehold.co/600x600?text=Foto+Tidak+Tersedia";
}
?>

<div class="container-fluid">

    <div class="mb-3">
        <a href="index.php?page=produk-detail&id=<?php echo $id_produk; ?>"
           class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Detail Produk
        </a>
    </div>

    <div class="card card-primary card-outline">

        <div class="card-header">
            <h3 class="card-title fw-bold">
                <i class="bi bi-bag-check"></i>
                Checkout Pesanan
            </h3>
        </div>

        <div class="card-body">

            <div class="row">

                <!-- INFORMASI PRODUK -->
                <div class="col-lg-5 mb-4">

                    <div class="card shadow-sm">

                        <div class="d-flex justify-content-center align-items-center"
                             style="height:280px;background:#f8f9fa;">

                            <img
                                src="<?php echo htmlspecialchars($url_gambar); ?>"
                                alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>"
                                style="width:100%;height:100%;object-fit:contain;padding:15px;"
                            >

                        </div>

                        <div class="card-body">

                            <h4 class="fw-bold">
                                <?php echo htmlspecialchars($produk['nama_produk']); ?>
                            </h4>

                            <p class="text-secondary">
                                Warna: <?php echo htmlspecialchars($produk['warna']); ?>
                            </p>

                            <p class="text-secondary">
                                Ukuran tersedia:
                                <?php echo htmlspecialchars($produk['ukuran']); ?>
                            </p>

                            <h4 class="text-primary fw-bold">
                                Rp <?php echo number_format((float)$produk['harga'], 0, ',', '.'); ?>
                            </h4>

                            <span class="badge bg-success">
                                Stok tersedia: <?php echo (int)$produk['stok']; ?>
                            </span>

                        </div>
                    </div>

                </div>

                <!-- FORM CHECKOUT -->
                <div class="col-lg-7">

                    <form action="pesanan_simpan.php" method="POST">

                        <input
                            type="hidden"
                            name="product_id"
                            value="<?php echo (int)$produk['id']; ?>"
                        >

                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-person"></i>
                            Informasi Penerima
                        </h5>

                        <div class="mb-3">
                            <label class="form-label">Nama Penerima</label>
                            <input
                                type="text"
                                name="nama_penerima"
                                class="form-control"
                                placeholder="Masukkan nama penerima"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor HP</label>
                            <input
                                type="tel"
                                name="no_hp"
                                class="form-control"
                                placeholder="Contoh: 081234567890"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat Pengiriman</label>
                            <textarea
                                name="alamat_pengiriman"
                                class="form-control"
                                rows="3"
                                placeholder="Masukkan alamat lengkap"
                                required
                            ></textarea>
                        </div>

                        <hr>

                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-credit-card"></i>
                            Informasi Pembayaran
                        </h5>

                        <div class="mb-3">
                            <label class="form-label">Metode Pembayaran</label>

                            <select
                                name="metode_pembayaran"
                                class="form-select"
                                required
                            >
                                <option value="">-- Pilih Pembayaran --</option>
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="COD">COD (Bayar di Tempat)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah Pembelian</label>

                            <input
                                type="number"
                                name="jumlah"
                                id="jumlah"
                                class="form-control"
                                min="1"
                                max="<?php echo (int)$produk['stok']; ?>"
                                value="1"
                                required
                            >

                            <small class="text-secondary">
                                Maksimal pembelian <?php echo (int)$produk['stok']; ?> produk.
                            </small>
                        </div>

                        <div class="card bg-light border-0 mb-3">
                            <div class="card-body">

                                <div class="d-flex justify-content-between">
                                    <span>Harga Produk</span>
                                    <strong>
                                        Rp <?php echo number_format((float)$produk['harga'], 0, ',', '.'); ?>
                                    </strong>
                                </div>

                                <hr>

                                <div class="d-flex justify-content-between">
                                    <span>Total Pembayaran</span>
                                    <strong class="text-primary fs-5" id="total_harga">
                                        Rp <?php echo number_format((float)$produk['harga'], 0, ',', '.'); ?>
                                    </strong>
                                </div>

                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-check-circle"></i>
                            Konfirmasi Pesanan
                        </button>

                    </form>

                </div>

            </div>

        </div>
    </div>
</div>

<script>
const jumlahInput = document.getElementById('jumlah');
const totalHarga = document.getElementById('total_harga');

const hargaProduk = <?php echo (float)$produk['harga']; ?>;

function hitungTotal() {
    let jumlah = parseInt(jumlahInput.value) || 1;

    const maksimal = parseInt(jumlahInput.max);

    if (jumlah < 1) jumlah = 1;
    if (jumlah > maksimal) jumlah = maksimal;

    jumlahInput.value = jumlah;

    const total = hargaProduk * jumlah;

    totalHarga.textContent = 'Rp ' + total.toLocaleString('id-ID');
}

jumlahInput.addEventListener('input', hitungTotal);
</script>
