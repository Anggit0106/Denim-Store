
<?php

$data_pesanan = $db->sql(
    "SELECT * FROM orders ORDER BY tanggal_pesanan DESC"
);

// Pemetaan status dan warna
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

?>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-cart-check"></i>
            Data Pesanan Pelanggan
        </h3>
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Pesanan</th>
                    <th>Nama Penerima</th>
                    <th>No. HP</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($data_pesanan)): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($data_pesanan as $pesanan): ?>

                        <?php
                        $status = strtolower(trim($pesanan['status'] ?? ''));

                        if ($status === '') {
                            $status = 'menunggu';
                        }

                        $status_info = $daftar_status[$status] ?? [
                            'label' => ucfirst($status),
                            'warna' => 'secondary'
                        ];
                        ?>

                        <tr>

                            <td><?php echo $no++; ?></td>

                            <td>
                                <?php echo htmlspecialchars($pesanan['kode_pesanan']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($pesanan['nama_penerima']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($pesanan['no_hp']); ?>
                            </td>

                            <td>
                                <?php echo date('d-m-Y H:i', strtotime($pesanan['tanggal_pesanan'])); ?>
                            </td>

                            <td>
                                Rp <?php echo number_format($pesanan['total'], 0, ',', '.'); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($pesanan['metode_pembayaran'] ?? '-'); ?>
                            </td>

                            <td>
                                <span class="badge bg-<?php echo $status_info['warna']; ?> px-3 py-2">
                                    <?php echo htmlspecialchars($status_info['label']); ?>
                                </span>
                            </td>

                            <td>
                                <a href="index.php?page=pesanan-detail&id=<?php echo (int) $pesanan['id']; ?>"
                                   class="btn btn-info btn-sm">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9" class="text-center">
                            Belum ada pesanan pelanggan.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>
