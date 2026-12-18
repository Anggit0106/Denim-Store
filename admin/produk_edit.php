
<?php

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID produk tidak valid.</div>";
    return;
}

$id = (int) $_GET['id'];

$data = $db->sql("SELECT * FROM products WHERE id = $id");

if (empty($data)) {
    echo "<div class='alert alert-danger'>Produk tidak ditemukan.</div>";
    return;
}

$produk = $data[0];
$pesan = '';

if (isset($_POST['update'])) {

    $nama_produk = trim($_POST['nama_produk']);
    $deskripsi = trim($_POST['deskripsi']);
    $harga = (int) $_POST['harga'];
    $stok = (int) $_POST['stok'];
    $ukuran = trim($_POST['ukuran']);
    $warna = trim($_POST['warna']);
    $status = $_POST['status'];

    $gambar = $produk['gambar'];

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

                $gambar_baru = uniqid('produk_') . '.' . $format[$tipe];

                if (move_uploaded_file(
                    $_FILES['gambar']['tmp_name'],
                    $folder . $gambar_baru
                )) {
                    $gambar = $gambar_baru;
                } else {
                    $pesan = 'Gagal mengunggah gambar.';
                }
            }
        }

        if ($pesan == '') {

            $db->save('products', [
                'nama_produk' => $nama_produk,
                'deskripsi' => $deskripsi,
                'harga' => $harga,
                'stok' => $stok,
                'ukuran' => $ukuran,
                'warna' => $warna,
                'gambar' => $gambar,
                'status' => $status
            ], [
                'id' => $id
            ]);

            if (
                $gambar != $produk['gambar'] &&
                !empty($produk['gambar'])
            ) {
                $file_lama = __DIR__ . '/../uploads/produk/' .
                    basename($produk['gambar']);

                if (is_file($file_lama)) {
                    unlink($file_lama);
                }
            }

            echo "<script>
                alert('Produk berhasil diperbarui!');
                window.location='index.php?page=produk';
            </script>";
            exit;
        }
    }
}

?>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Edit Produk</h3>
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
                       value="<?php echo htmlspecialchars($produk['nama_produk']); ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi"
                          class="form-control"
                          rows="4"><?php echo htmlspecialchars($produk['deskripsi']); ?></textarea>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number"
                           name="harga"
                           class="form-control"
                           min="0"
                           value="<?php echo $produk['harga']; ?>"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number"
                           name="stok"
                           class="form-control"
                           min="0"
                           value="<?php echo $produk['stok']; ?>"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Ukuran</label>
                    <input type="text"
                           name="ukuran"
                           class="form-control"
                           value="<?php echo htmlspecialchars($produk['ukuran']); ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Warna</label>
                    <input type="text"
                           name="warna"
                           class="form-control"
                           value="<?php echo htmlspecialchars($produk['warna']); ?>">
                </div>

            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Saat Ini</label><br>

                <?php if (!empty($produk['gambar'])): ?>
                    <img src="../uploads/produk/<?php echo htmlspecialchars($produk['gambar']); ?>"
                         width="120"
                         class="mb-2"
                         alt="Gambar produk">
                <?php else: ?>
                    <p>Belum ada gambar.</p>
                <?php endif; ?>

                <input type="file"
                       name="gambar"
                       class="form-control"
                       accept=".jpg,.jpeg,.png,.webp">
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>

                <select name="status" class="form-control">

                    <option value="aktif"
                        <?php echo $produk['status'] == 'aktif' ? 'selected' : ''; ?>>
                        Aktif
                    </option>

                    <option value="nonaktif"
                        <?php echo $produk['status'] == 'nonaktif' ? 'selected' : ''; ?>>
                        Tidak Aktif
                    </option>

                </select>
            </div>

            <button type="submit"
                    name="update"
                    class="btn btn-primary">
                <i class="bi bi-save"></i>
                Update Produk
            </button>

            <a href="index.php?page=produk"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>
