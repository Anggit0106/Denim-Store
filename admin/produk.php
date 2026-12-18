
<?php

$data_produk = $db->sql(
    "SELECT * FROM products ORDER BY id DESC"
);

?>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Data Produk</h3>

        <div class="card-tools">
            <a href="index.php?page=produk-tambah"
               class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle"></i>
                Tambah Produk
            </a>
        </div>
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Ukuran</th>
                    <th>Warna</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($data_produk)): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($data_produk as $produk): ?>

                    <tr>

                        <td><?php echo $no++; ?></td>

                        <td>
                            <?php if (!empty($produk['gambar'])): ?>
                                <img
                                    src="../uploads/produk/<?php echo htmlspecialchars($produk['gambar']); ?>"
                                    width="65"
                                    height="65"
                                    style="object-fit:cover;">
                            <?php else: ?>
                                Tidak ada gambar
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($produk['nama_produk']); ?>
                        </td>

                        <td>
                            Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?>
                        </td>

                        <td><?php echo $produk['stok']; ?></td>

                        <td><?php echo htmlspecialchars($produk['ukuran']); ?></td>

                        <td><?php echo htmlspecialchars($produk['warna']); ?></td>

                        <td>
                            <?php if ($produk['status'] == 'aktif'): ?>
                                <span class="badge bg-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <a href="index.php?page=produk-edit&id=<?php echo $produk['id']; ?>"
                               class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <a href="index.php?page=produk-hapus&id=<?php echo $produk['id']; ?>"
                               class="btn btn-danger btn-sm btn-hapus">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9" class="text-center">
                            Belum ada data produk.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>
