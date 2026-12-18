
<?php

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID pesanan tidak valid.</div>";
    return;
}

$id = (int) $_GET['id'];

$data = $db->sql(
    "SELECT * FROM orders WHERE id = $id"
);

if (empty($data)) {
    echo "<div class='alert alert-danger'>Pesanan tidak ditemukan.</div>";
    return;
}

$pesanan = $data[0];

$daftar_status = [
    'menunggu',
    'diproses',
    'dikirim',
    'selesai',
    'dibatalkan'
];

$pesan = '';

if (isset($_POST['update'])) {

    $status = $_POST['status'] ?? '';

    if (!in_array($status, $daftar_status, true)) {

        $pesan = 'Status pesanan tidak valid.';

    } else {

        $hasil = $db->save('orders', [
            'status' => $status
        ], [
            'id' => $id
        ]);

        if ($hasil) {

            echo "<script>
                alert('Status pesanan berhasil diperbarui!');
                window.location='index.php?page=pesanan-detail&id=$id';
            </script>";

            exit;

        } else {

            $pesan = 'Gagal memperbarui status pesanan.';

        }
    }
}

?>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Ubah Status Pesanan</h3>
    </div>

    <div class="card-body">

        <?php if ($pesan != ''): ?>

            <div class="alert alert-danger">
                <?php echo htmlspecialchars($pesan); ?>
            </div>

        <?php endif; ?>

        <div class="mb-3">

            <label class="form-label">Kode Pesanan</label>

            <input type="text"
                   class="form-control"
                   value="<?php echo htmlspecialchars($pesanan['kode_pesanan']); ?>"
                   readonly>

        </div>

        <div class="mb-3">

            <label class="form-label">Nama Penerima</label>

            <input type="text"
                   class="form-control"
                   value="<?php echo htmlspecialchars($pesanan['nama_penerima']); ?>"
                   readonly>

        </div>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">Status Pesanan</label>

                <select name="status" class="form-control" required>

                    <?php foreach ($daftar_status as $status): ?>

                        <option value="<?php echo $status; ?>"
                            <?php echo $pesanan['status'] == $status ? 'selected' : ''; ?>>

                            <?php echo ucfirst($status); ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <button type="submit"
                    name="update"
                    class="btn btn-primary">

                <i class="bi bi-save"></i>
                Simpan Perubahan

            </button>

            <a href="index.php?page=pesanan"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>
