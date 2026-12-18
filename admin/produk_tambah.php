
<?php

$pesan = '';

if (isset($_POST['simpan'])) {

    $nama_produk = trim($_POST['nama_produk']);
    $deskripsi = trim($_POST['deskripsi']);
    $harga = (int) $_POST['harga'];
    $stok = (int) $_POST['stok'];
    $ukuran = trim($_POST['ukuran']);
    $warna = trim($_POST['warna']);
    $status = $_POST['status'];

    $gambar = '';

    if ($nama_produk == '' || $harga < 0 || $stok < 0) {
        $pesan = 'Data produk tidak valid.';
    } elseif (!in_array($status, ['aktif', 'nonaktif'])) {
        $pesan = 'Status produk tidak valid.';
    } else {

        if (!empty($_FILES['gambar']['name'])) {

            $folder = __DIR__ . '/../uploads/produk/';

            $tipe = mime_content_type($_FILES['gambar']['tmp_name']);

            $format = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (
                $_FILES['gambar']['error'] !== UPLOAD_ERR_OK ||
                !isset($format[$tipe]) ||
                $_FILES['gambar']['size'] > 2 * 1024 * 1024
            ) {
                $pesan = 'Gambar harus JPG, PNG, atau WEBP maksimal 2 MB.';
            } else {

                $gambar = uniqid('produk_') . '.' . $format[$tipe];

                if (!move_uploaded_file(
                    $_FILES['gambar']['tmp_name'],
                    $folder . $gambar
                )) {
                    $pesan = 'Gagal mengunggah gambar.';
                }
            }
        }

        if ($pesan == '') {

            $db->insert('products', [
                'nama_produk' => $nama_produk,
                'deskripsi' => $deskripsi,
                'harga' => $harga,
                'stok' => $stok,
                'ukuran' => $ukuran,
                'warna' => $warna,
                'gambar' => $gambar,
                'status' => $status
            ]);

            echo "<script>
                alert('Produk berhasil ditambahkan!');
                window.location='index.php?page=produk';
            </script>";
            exit;
        }
    }
}

?>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Tambah Produk</h3>
    </div>

    <div class="card-body">

        <?php if ($pesan != ''): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($pesan); ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text"
                       name="nama_produk"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi"
                          class="form-control"
                          rows="4"></textarea>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number"
                           name="harga"
                           class="form-control"
                           min="0"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number"
                           name="stok"
                           class="form-control"
                           min="0"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Ukuran</label>
                    <input type="text"
                           name="ukuran"
                           class="form-control"
                           placeholder="Contoh: S, M, L, XL">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Warna</label>
                    <input type="text"
                           name="warna"
                           class="form-control"
                           placeholder="Contoh: Navy Blue">
                </div>

            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Produk</label>
                <input type="file"
                       name="gambar"
                       class="form-control"
                       accept=".jpg,.jpeg,.png,.webp">
                <small class="text-muted">
                    Format JPG, PNG, WEBP. Maksimal 2 MB.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Status Produk</label>
                <select name="status" class="form-control">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Tidak Aktif</option>
                </select>
            </div>

            <button type="submit"
                    name="simpan"
                    class="btn btn-primary">
                <i class="bi bi-save"></i>
                Simpan Produk
            </button>

            <a href="index.php?page=produk"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>
