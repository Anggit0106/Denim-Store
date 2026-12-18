
<?php

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    echo "<div class='alert alert-danger'>
        ID pelanggan tidak valid.
    </div>";

    return;
}

$id = (int) $_GET['id'];

$data = $db->sql(
    "SELECT id, nama, user, email, no_hp, alamat, created_at
     FROM users
     WHERE id = $id AND role = 'pelanggan'"
);

if (empty($data)) {

    echo "<div class='alert alert-danger'>
        Data pelanggan tidak ditemukan.
    </div>";

    return;
}

$pelanggan = $data[0];

?>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-person-vcard"></i>
            Detail Pelanggan
        </h3>
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-3 text-center mb-3">

                <div class="border rounded p-4">

                    <i class="bi bi-person-circle"
                       style="font-size: 100px; color: #6c757d;">
                    </i>

                    <h5 class="mt-3">
                        <?php echo htmlspecialchars($pelanggan['nama']); ?>
                    </h5>

                    <span class="badge bg-success">
                        Pelanggan
                    </span>

                </div>

            </div>

            <div class="col-md-9">

                <table class="table table-bordered">

                    <tr>
                        <th width="200">ID Pelanggan</th>
                        <td>
                            <?php echo $pelanggan['id']; ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Nama Lengkap</th>
                        <td>
                            <?php echo htmlspecialchars($pelanggan['nama']); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Username</th>
                        <td>
                            <?php echo htmlspecialchars($pelanggan['user']); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>
                            <?php echo htmlspecialchars($pelanggan['email']); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Nomor HP</th>
                        <td>
                            <?php echo htmlspecialchars($pelanggan['no_hp'] ?? '-'); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Alamat</th>
                        <td>
                            <?php echo !empty($pelanggan['alamat'])
                                ? nl2br(htmlspecialchars($pelanggan['alamat']))
                                : '-'; ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Tanggal Bergabung</th>
                        <td>
                            <?php
                            echo !empty($pelanggan['created_at'])
                                ? date('d-m-Y H:i', strtotime($pelanggan['created_at']))
                                : '-';
                            ?>
                        </td>
                    </tr>

                </table>

                <a href="index.php?page=pelanggan"
                   class="btn btn-secondary">

                    <i class="bi bi-arrow-left"></i>
                    Kembali

                </a>

            </div>

        </div>

    </div>

</div>
