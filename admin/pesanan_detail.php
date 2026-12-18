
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

$detail = $db->sql(
    "SELECT * FROM order_details WHERE order_id = $id"
);

// Pemetaan status pesanan
$daftar_status = [
    'menunggu' => [
        'label' => 'Menunggu',
        'warna' => 'warning'
    ],
    'pending' => [
        'label' => 'Menunggu',
        'warna' => 'warning'
    ],
    'diproses' => [
        'label' => 'Diproses',
        'warna' => 'info'
    ],
    'processing' => [
        'label' => 'Diproses',
        'warna' => 'info'
    ],
    'dikirim' => [
        'label' => 'Dikirim',
        'warna' => 'primary'
    ],
    'shipped' => [
        'label' => 'Dikirim',
        'warna' => 'primary'
    ],
    'selesai' => [
        'label' => 'Selesai',
        'warna' => 'success'
    ],
    'completed' => [
        'label' => 'Selesai',
        'warna' => 'success'
    ],
    'dibatalkan' => [
        'label' => 'Dibatalkan',
        'warna' => 'danger'
    ],
    'cancelled' => [
        'label' => 'Dibatalkan',
        'warna' => 'danger'
    ]
];

$status = strtolower(trim($pesanan['status'] ?? ''));

if ($status === '') {
    $status = 'menunggu';
}

$status_info = $daftar_status[$status] ?? [
    'label' => ucfirst($status),
    'warna' => 'secondary'
];

?>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-receipt"></i>
            Detail Pesanan
        </h3>
    </div>

    <div class="card-body">

        <h5 class="mb-3">Informasi Pesanan</h5>

        <table class="table table-bordered">

            <tr>
                <th width="200">Kode Pesanan</th>
                <td>
                    <?php echo htmlspecialchars($pesanan['kode_pesanan']); ?>
                </td>
            </tr>

            <tr>
                <th>Nama Penerima</th>
                <td>
                    <?php echo htmlspecialchars($pesanan['nama_penerima']); ?>
                </td>
            </tr>

            <tr>
                <th>Nomor HP</th>
                <td>
                    <?php echo htmlspecialchars($pesanan['no_hp']); ?>
                </td>
            </tr>

            <tr>
                <th>Alamat Pengiriman</th>
                <td>
                    <?php echo nl2br(htmlspecialchars($pesanan['alamat_pengiriman'])); ?>
                </td>
            </tr>

            <tr>
                <th>Tanggal Pesanan</th>
                <td>
                    <?php echo htmlspecialchars($pesanan['tanggal_pesanan']); ?>
                </td>
            </tr>

            <tr>
                <th>Metode Pembayaran</th>
                <td>
                    <?php echo htmlspecialchars($pesanan['metode_pembayaran'] ?? '-'); ?>
                </td>
            </tr>

            <tr>
                <th>Status Pesanan</th>
                <td>
                    <span class="badge bg-<?php echo $status_info['warna']; ?> px-3 py-2">
                        <?php echo htmlspecialchars($status_info['label']); ?>
                    </span>
                </td>
            </tr>

        </table>

        <h5 class="mt-4 mb-3">Produk yang Dibeli</h5>

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($detail)): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($detail as $item): ?>

                            <tr>

                                <td><?php echo $no++; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($item['nama_produk']); ?>
                                </td>

                                <td>
                                    Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?>
                                </td>

                                <td>
                                    <?php echo (int) $item['jumlah']; ?>
                                </td>

                                <td>
                                    Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="text-center">
                                Tidak ada detail produk.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">
                            Total Pesanan
                        </th>
                        <th>
                            Rp <?php echo number_format($pesanan['total'], 0, ',', '.'); ?>
                        </th>
                    </tr>
                </tfoot>

            </table>

        </div>

        <div class="mt-3">

            <a href="index.php?page=pesanan"
               class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

            <a href="index.php?page=pesanan-status&id=<?php echo $id; ?>"
               class="btn btn-warning">
                <i class="bi bi-pencil-square"></i>
                Ubah Status
            </a>

        </div>

    </div>

</div>
