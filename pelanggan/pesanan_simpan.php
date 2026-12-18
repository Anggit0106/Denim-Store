
<?php

session_start();

// ======================================
// 1. KONEKSI DATABASE
// ======================================

require_once __DIR__ . '/../config.php';

$db = new Database();

// ======================================
// 2. CEK LOGIN PELANGGAN
// ======================================

if (!isset($_SESSION['pelanggan'])) {
    header("Location: ../");
    exit;
}

// ======================================
// 3. CEK METODE PENGIRIMAN DATA
// ======================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php?page=produk");
    exit;
}

// ======================================
// 4. MENGAMBIL DATA FORM
// ======================================

$user_id = (int) ($_SESSION['user_id'] ?? 0);

$product_id = (int) ($_POST['product_id'] ?? 0);
$jumlah = (int) ($_POST['jumlah'] ?? 0);

$nama_penerima = trim($_POST['nama_penerima'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$alamat_pengiriman = trim($_POST['alamat_pengiriman'] ?? '');
$metode_pembayaran = trim($_POST['metode_pembayaran'] ?? '');

// ======================================
// 5. VALIDASI DATA
// ======================================

if (
    $user_id <= 0 ||
    $product_id <= 0 ||
    $jumlah <= 0 ||
    $nama_penerima === '' ||
    $no_hp === '' ||
    $alamat_pengiriman === ''
) {
    echo "<script>
        alert('Data pesanan belum lengkap!');
        window.location.href = 'index.php?page=produk';
    </script>";
    exit;
}

if (!in_array($metode_pembayaran, ['Transfer Bank', 'COD'], true)) {
    echo "<script>
        alert('Metode pembayaran tidak valid!');
        window.location.href = 'index.php?page=produk';
    </script>";
    exit;
}

// ======================================
// 6. MENGAMBIL DATA PRODUK
// ======================================

$data_produk = $db->sql(
    "SELECT * FROM products
     WHERE id = $product_id
     AND status = 'aktif'
     LIMIT 1"
);

if (empty($data_produk)) {
    echo "<script>
        alert('Produk tidak ditemukan atau sudah tidak aktif!');
        window.location.href = 'index.php?page=produk';
    </script>";
    exit;
}

$produk = $data_produk[0];

$harga = (float) $produk['harga'];
$stok = (int) $produk['stok'];

// ======================================
// 7. CEK STOK PRODUK
// ======================================

if ($jumlah > $stok) {
    echo "<script>
        alert('Stok produk tidak mencukupi!');
        window.location.href = 'index.php?page=produk-detail&id=$product_id';
    </script>";
    exit;
}

// ======================================
// 8. MENGHITUNG TOTAL
// ======================================

$subtotal = $harga * $jumlah;
$total = $subtotal;

// ======================================
// 9. MEMBUAT KODE PESANAN
// ======================================

$kode_pesanan = 'ORD-' . date('YmdHis') . '-' . $user_id;

// ======================================
// 10. MENYIMPAN PESANAN
// ======================================

try {

    $data_order = [
        'kode_pesanan' => $kode_pesanan,
        'user_id' => $user_id,
        'tanggal_pesanan' => date('Y-m-d H:i:s'),
        'total' => $total,
        'nama_penerima' => $nama_penerima,
        'no_hp' => $no_hp,
        'alamat_pengiriman' => $alamat_pengiriman,
        'metode_pembayaran' => $metode_pembayaran,
        'status' => 'menunggu'
    ];

    $simpan_order = $db->insert('orders', $data_order);

    if (!$simpan_order) {
        throw new Exception('Gagal menyimpan data pesanan.');
    }

    // ======================================
    // 11. MENGAMBIL ID PESANAN TERAKHIR
    // ======================================

    $data_id = $db->sql(
        "SELECT LAST_INSERT_ID() AS id"
    );

    if (empty($data_id) || empty($data_id[0]['id'])) {
        throw new Exception('ID pesanan tidak ditemukan.');
    }

    $order_id = (int) $data_id[0]['id'];

    // ======================================
    // 12. MENYIMPAN DETAIL PESANAN
    // ======================================

    $data_detail = [
        'order_id' => $order_id,
        'product_id' => $product_id,
        'nama_produk' => $produk['nama_produk'],
        'harga' => $harga,
        'jumlah' => $jumlah,
        'subtotal' => $subtotal
    ];

    $simpan_detail = $db->insert('order_details', $data_detail);

    if (!$simpan_detail) {
        // Hapus pesanan utama jika detail gagal disimpan
        $db->sql(
            "DELETE FROM orders WHERE id = $order_id"
        );

        throw new Exception('Gagal menyimpan detail pesanan.');
    }

    // ======================================
    // 13. MENGURANGI STOK PRODUK
    // ======================================

    $db->sql(
        "UPDATE products
         SET stok = stok - $jumlah
         WHERE id = $product_id
         AND stok >= $jumlah"
    );

    // ======================================
    // 14. BERHASIL
    // ======================================

    echo "<script>
        alert('Pesanan berhasil disimpan!');
        window.location.href = 'index.php?page=pesanan-saya';
    </script>";
    exit;

} catch (Exception $e) {

    echo "<script>
        alert(" . json_encode('Terjadi kesalahan: ' . $e->getMessage()) . ");
        window.location.href = 'index.php?page=produk';
    </script>";
    exit;

}

?>
