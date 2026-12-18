
<?php
// Mengambil ID pelanggan yang sedang login
$user_id = (int) ($_SESSION['user_id'] ?? 0);

// Mengambil data pesanan pelanggan
$data_pesanan = $db->sql(
    "SELECT * FROM orders
     WHERE user_id = $user_id
     ORDER BY id DESC"
);

// Memastikan hasil query berbentuk array
if (!is_array($data_pesanan)) {
    $data_pesanan = [];
}
?>

<style>
    /* =====================================
       HALAMAN PESANAN SAYA
    ===================================== */

    .pesanan-container {
        color: #000000;
    }

    .pesanan-container .card {
        background-color: #ffffff;
        border-radius: 8px;
    }

    /* JUDUL DAN DESKRIPSI */
    .pesanan-container h4,
    .pesanan-container h5,
    .pesanan-container p,
    .pesanan-container .card-title {
        color: #000000 !important;
    }

    /* =====================================
       TABEL PESANAN
    ===================================== */

    .pesanan-container .table {
        color: #000000 !important;
        margin-bottom: 0;
    }

    .pesanan-container .table th,
    .pesanan-container .table td {
        color: #000000 !important;
        vertical-align: middle;
        padding: 12px;
    }

    .pesanan-container .table thead th {
        background-color: #f4f6f9 !important;
        font-weight: bold;
        white-space: nowrap;
    }

    /* =====================================
       KOTAK STATUS PESANAN
    ===================================== */

    .pesanan-container .status-box {
        display: inline-block;
        min-width: 105px;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: bold;
        text-align: center;
        border: 1px solid transparent;
        line-height: 1.4;
    }

    .pesanan-container .status-pending {
        background-color: #fff3cd !important;
        color: #856404 !important;
        border-color: #856404;
    }

    .pesanan-container .status-diproses {
        background-color: #cff4fc !important;
        color: #055160 !important;
        border-color: #055160;
    }

    .pesanan-container .status-dikirim {
        background-color: #cfe2ff !important;
        color: #084298 !important;
        border-color: #084298;
    }

    .pesanan-container .status-selesai {
        background-color: #d1e7dd !important;
        color: #0f5132 !important;
        border-color: #0f5132;
    }

    .pesanan-container .status-dibatalkan {
        background-color: #f8d7da !important;
        color: #842029 !important;
        border-color: #842029;
    }

    .pesanan-container .status-lainnya {
        background-color: #e2e3e5 !important;
        color: #41464b !important;
        border-color: #41464b;
    }

    /* =====================================
       TOMBOL DETAIL
    ===================================== */

    .pesanan-container a.btn-primary {
        background-color: #23445c !important;
        border-color: #23445c !important;
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
    }

    .pesanan-container a.btn-primary:hover {
        background-color: #172f42 !important;
        border-color: #172f42 !important;
        color: #ffffff !important;
    }

    .pesanan-container a.btn-primary i {
        color: #ffffff !important;
    }

    /* =====================================
       PESANAN KOSONG
    ===================================== */

    .pesanan-container .empty-state {
        padding: 45px 15px;
        text-align: center;
    }

    .pesanan-container .empty-state i {
        font-size: 55px;
        color: #adb5bd;
    }

    .pesanan-container .empty-state h5,
    .pesanan-container .empty-state p {
        color: #000000 !important;
    }
</style>


<div class="pesanan-container">

    <div class="container-fluid">

        <!-- JUDUL HALAMAN -->
        <div class="row mb-3">

            <div class="col-12">

                <h4 style="font-weight: bold;">
                    <i class="bi bi-cart-check"></i>
                    Pesanan Saya
                </h4>

                <p>
                    Berikut adalah daftar pesanan yang pernah kamu buat.
                </p>

            </div>

        </div>


        <!-- CARD RIWAYAT PESANAN -->
        <div class="card shadow-sm border-0">

            <div class="card-header bg-white">

                <h3 class="card-title">

                    <i class="bi bi-receipt"></i>
                    Riwayat Pesanan

                </h3>

            </div>


            <div class="card-body">

                <?php if (!empty($data_pesanan)): ?>

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead>

                                <tr>
                                    <th class="text-center">No</th>
                                    <th>Kode Pesanan</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Metode Pembayaran</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>

                            </thead>


                            <tbody>

                                <?php
                                $no = 1;

                                foreach ($data_pesanan as $pesanan):

                                    $status = strtolower(
                                        trim($pesanan['status'] ?? '')
                                    );

                                    // Menentukan tampilan status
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

                                    <tr>

                                        <!-- NOMOR -->
                                        <td class="text-center">
                                            <?= $no++; ?>
                                        </td>


                                        <!-- KODE PESANAN -->
                                        <td>
                                            <strong>
                                                <?= htmlspecialchars(
                                                    $pesanan['kode_pesanan']
                                                ); ?>
                                            </strong>
                                        </td>


                                        <!-- TANGGAL -->
                                        <td>
                                            <?= date(
                                                'd-m-Y H:i',
                                                strtotime($pesanan['tanggal_pesanan'])
                                            ); ?>
                                        </td>


                                        <!-- TOTAL -->
                                        <td>
                                            Rp <?= number_format(
                                                (float) $pesanan['total'],
                                                0,
                                                ',',
                                                '.'
                                            ); ?>
                                        </td>


                                        <!-- METODE PEMBAYARAN -->
                                        <td>
                                            <?= htmlspecialchars(
                                                $pesanan['metode_pembayaran']
                                            ); ?>
                                        </td>


                                        <!-- STATUS DALAM KOTAK -->
                                        <td class="text-center">

                                            <span class="status-box <?= $class_status; ?>">
                                                <?= htmlspecialchars($nama_status); ?>
                                            </span>

                                        </td>


                                        <!-- TOMBOL DETAIL -->
                                        <td class="text-center">

                                            <a
                                                href="index.php?page=pesanan-detail&id=<?= (int) $pesanan['id']; ?>"
                                                class="btn btn-primary btn-sm"
                                            >
                                                <i class="bi bi-eye"></i>
                                                Detail
                                            </a>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php else: ?>

                    <!-- JIKA BELUM ADA PESANAN -->
                    <div class="empty-state">

                        <i class="bi bi-receipt-cutoff"></i>

                        <h5 class="mt-3" style="font-weight: bold;">
                            Belum Ada Pesanan
                        </h5>

                        <p>
                            Kamu belum memiliki riwayat pesanan.
                        </p>

                        <a
                            href="index.php?page=produk"
                            class="btn btn-primary"
                        >
                            <i class="bi bi-bag"></i>
                            Lihat Katalog Produk
                        </a>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>
