
<?php
// Memastikan ID pesanan tersedia
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID pesanan tidak valid.</div>";
    return;
}

$id_pesanan = (int) $_GET['id'];
$user_id = (int) ($_SESSION['user_id'] ?? 0);

// Mengambil data pesanan milik pelanggan yang sedang login
$data_pesanan = $db->sql(
    "SELECT * FROM orders
     WHERE id = $id_pesanan
     AND user_id = $user_id
     LIMIT 1"
);

// Memeriksa apakah pesanan ditemukan
if (!is_array($data_pesanan) || empty($data_pesanan)) {
    echo "
    <div class='alert alert-warning'>
        Pesanan tidak ditemukan atau kamu tidak memiliki akses ke pesanan ini.
    </div>
    <a href='index.php?page=pesanan-saya' class='btn btn-primary'>
        Kembali ke Pesanan Saya
    </a>";
    return;
}

$pesanan = $data_pesanan[0];

// Mengambil rincian produk pesanan
$data_detail = $db->sql(
    "SELECT * FROM order_details
     WHERE order_id = $id_pesanan
     ORDER BY id ASC"
);

if (!is_array($data_detail)) {
    $data_detail = [];
}

// Menentukan tampilan status
$status = strtolower(trim($pesanan['status'] ?? ''));

switch ($status) {
    case 'pending':
        $nama_status = 'Menunggu';
        $class_status = 'status-pending';
        break;

    case 'diproses':
        $nama_status = 'Diproses';
        $class_status = 'status-diproses';
        break;

    case 'dikirim':
        $nama_status = 'Dikirim';
        $class_status = 'status-dikirim';
        break;

    case 'selesai':
        $nama_status = 'Selesai';
        $class_status = 'status-selesai';
        break;

    case 'dibatalkan':
        $nama_status = 'Dibatalkan';
        $class_status = 'status-dibatalkan';
        break;

    default:
        $nama_status = ucfirst($status ?: 'Belum ditentukan');
        $class_status = 'status-lainnya';
        break;
}
?>

<style>
    .detail-pesanan,
    .detail-pesanan h4,
    .detail-pesanan h5,
    .detail-pesanan p,
    .detail-pesanan th,
    .detail-pesanan td,
    .detail-pesanan .card-title {
        color: #000000 !important;
    }

    .detail-pesanan .card {
        border-radius: 8px;
        background: #ffffff;
    }

    .detail-pesanan .table th {
        background: #f4f6f9;
        font-weight: bold;
    }

    .detail-pesanan .table th,
    .detail-pesanan .table td {
        padding: 12px;
        vertical-align: middle;
    }

    .detail-pesanan .status-box {
        display: inline-block;
        min-width: 105px;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: bold;
        text-align: center;
        border: 1px solid transparent;
    }

    .detail-pesanan .status-pending {
        background: #fff3cd;
        color: #856404 !important;
        border-color: #856404;
    }

    .detail-pesanan .status-diproses {
        background: #cff4fc;
        color: #055160 !important;
        border-color: #055160;
    }

    .detail-pesanan .status-dikirim {
        background: #cfe2ff;
        color: #084298 !important;
        border-color: #084298;
    }

    .detail-pesanan .status-selesai {
        background: #d1e7dd;
        color: #0f5132 !important;
        border-color: #0f5132;
    }

    .detail-pesanan .status-dibatalkan {
        background: #f8d7da;
        color: #842029 !important;
        border-color: #842029;
    }

    .detail-pesanan .status-lainnya {
        background: #e2e3e5;
        color: #41464b !important;
        border-color: #41464b;
    }

    .detail-pesanan .btn-primary {
        color: #ffffff !important;
    }
</style>

<div class="detail-pesanan">

    <!-- JUDUL HALAMAN -->
    <div class="row mb-3">
        <div class="col-12">

            <h4 class="fw-bold">
                <i class="bi bi-receipt"></i>
                Detail Pesanan
            </h4>

            <p>
                Informasi lengkap mengenai pesanan kamu.
            </p>

        </div>
    </div>


    <!-- INFORMASI PESANAN -->
    <div class="card shadow-sm border-0 mb-3">

        <div class="card-header bg-white">
            <h3 class="card-title fw-bold">
                Informasi Pesanan
            </h3>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <strong>Kode Pesanan:</strong>
                    <p>
                        <?= htmlspecialchars($pesanan['kode_pesanan']); ?>
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Tanggal Pesanan:</strong>
                    <p>
                        <?= date(
                            'd-m-Y H:i',
                            strtotime($pesanan['tanggal_pesanan'])
                        ); ?>
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Status Pesanan:</strong>
                    <p>
                        <span class="status-box <?= $class_status; ?>">
                            <?= htmlspecialchars($nama_status); ?>
                        </span>
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Metode Pembayaran:</strong>
                    <p>
                        <?= htmlspecialchars($pesanan['metode_pembayaran']); ?>
                    </p>
                </div>

            </div>

        </div>
    </div>


    <!-- INFORMASI PENERIMA -->
    <div class="card shadow-sm border-0 mb-3">

        <div class="card-header bg-white">
            <h3 class="card-title fw-bold">
                <i class="bi bi-geo-alt"></i>
                Informasi Pengiriman
            </h3>
        </div>

        <div class="card-body">

            <div class="mb-3">
                <strong>Nama Penerima:</strong>
                <p>
                    <?= htmlspecialchars($pesanan['nama_penerima']); ?>
                </p>
            </div>

            <div class="mb-3">
                <strong>Nomor HP:</strong>
                <p>
                    <?= htmlspecialchars($pesanan['no_hp']); ?>
                </p>
            </div>

            <div class="mb-0">
                <strong>Alamat Pengiriman:</strong>
                <p>
                    <?= nl2br(htmlspecialchars($pesanan['alamat_pengiriman'])); ?>
                </p>
            </div>

        </div>
    </div>


    <!-- RINCIAN PRODUK -->
    <div class="card shadow-sm border-0 mb-3">

        <div class="card-header bg-white">
            <h3 class="card-title fw-bold">
                <i class="bi bi-box-seam"></i>
                Rincian Produk
            </h3>
        </div>

        <div class="card-body">

            <?php if (!empty($data_detail)): ?>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover">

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

                            <?php
                            $no = 1;

                            foreach ($data_detail as $detail):
                            ?>

                                <tr>

                                    <td>
                                        <?= $no++; ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($detail['nama_produk']); ?>
                                    </td>

                                    <td>
                                        Rp <?= number_format(
                                            (float) $detail['harga'],
                                            0,
                                            ',',
                                            '.'
                                        ); ?>
                                    </td>

                                    <td>
                                        <?= (int) $detail['jumlah']; ?>
                                    </td>

                                    <td>
                                        Rp <?= number_format(
                                            (float) $detail['subtotal'],
                                            0,
                                            ',',
                                            '.'
                                        ); ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="alert alert-warning mb-0">
                    Rincian produk pesanan belum tersedia.
                </div>

            <?php endif; ?>

            <!-- TOTAL PESANAN -->
            <div class="text-end mt-3">

                <h5 class="fw-bold">
                    Total Pesanan:
                    <span style="color: #23445c;">
                        Rp <?= number_format(
                            (float) $pesanan['total'],
                            0,
                            ',',
                            '.'
                        ); ?>
                    </span>
                </h5>

            </div>

        </div>
    </div>


    <!-- TOMBOL KEMBALI -->
    <div class="mb-4">

        <a href="index.php?page=pesanan-saya"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>
            Kembali ke Pesanan Saya

        </a>

    </div>

</div>
