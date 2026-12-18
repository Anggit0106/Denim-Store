
<?php

$data_pelanggan = $db->sql(
    "SELECT id, nama, user, email, no_hp, alamat, created_at
     FROM users
     WHERE role = 'pelanggan'
     ORDER BY id DESC"
);

?>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-people"></i>
            Data Pelanggan
        </h3>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pelanggan</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Tanggal Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($data_pelanggan)): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($data_pelanggan as $pelanggan): ?>

                        <tr>

                            <td><?php echo $no++; ?></td>

                            <td>
                                <?php echo htmlspecialchars($pelanggan['nama']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($pelanggan['user']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($pelanggan['email']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($pelanggan['no_hp'] ?? '-'); ?>
                            </td>

                            <td>
                                <?php
                                echo !empty($pelanggan['created_at'])
                                    ? date('d-m-Y', strtotime($pelanggan['created_at']))
                                    : '-';
                                ?>
                            </td>

                            <td>

                                <a href="index.php?page=pelanggan-detail&id=<?php echo (int)$pelanggan['id']; ?>"
                                   class="btn btn-info btn-sm">

                                    <i class="bi bi-eye"></i>
                                    Detail

                                </a>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada pelanggan yang terdaftar.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>
