


<?php
session_start();
error_reporting(0);

// Cek sesi admin
if (isset($_SESSION['admin'])) {
    header("Location: ./admin/");
    exit;
}

// Cek sesi pelanggan
if (isset($_SESSION['pelanggan'])) {
    header("Location: ./pelanggan/");
    exit;
}

if (isset($_POST['clogin'])) {

    $tuser = $_POST['tuser'];
    $tpass = md5($_POST['tpass']);

    require_once 'config.php';
    $db = new Database();

    // Cek username dan password seperti SIAKAD
    $ada = $db->countWhere("users", [
        'user' => $tuser,
        'pass' => $tpass
    ]);

    if ($ada > 0) {

        $d = $db->get("users", [
            'user' => $tuser
        ]);

        $role = $d['role'];

        if ($role == 'admin' || $role == 'pelanggan') {

            $_SESSION[$role] = true;
            $_SESSION['user_id'] = $d['id'];
            $_SESSION['user_role'] = $role;
            $_SESSION['nama'] = $d['nama'];
            $_SESSION['user'] = $d['user'];

            header("Location: ./$role/");
            exit;

        } else {
            $pesan = "Role pengguna tidak valid!";
        }

    } else {
        $pesan = "Username atau Password salah!";
    }
}
?>



<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | DENIM STORE</title>

    <link rel="stylesheet" href="assets/css/adminlte.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="login-page bg-body-secondary">

<div class="login-box">

    <div class="card card-outline card-primary">

        <div class="card-header text-center">
            <h2><b>DENIM</b> STORE</h2>
            <p class="text-secondary">
                Fashion Denim Store
            </p>
        </div>

        <div class="card-body login-card-body">

            <p class="login-box-msg">
                Silakan login untuk melanjutkan
            </p>

            <?php if (isset($pesan)) { ?>
                <div class="alert alert-danger">
                    <?php echo $pesan; ?>
                </div>
            <?php } ?>

            <form method="POST">

                <div class="input-group mb-3">
                    <input
                        type="text"
                        name="tuser"
                        class="form-control"
                        placeholder="Username"
                        required
                    >
                    <div class="input-group-text">
                        <span class="bi bi-person"></span>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <input
                        type="password"
                        name="tpass"
                        class="form-control"
                        placeholder="Password"
                        required
                    >
                    <div class="input-group-text">
                        <span class="bi bi-lock"></span>
                    </div>
                </div>

                <div class="d-grid">
                    <button
                        type="submit"
                        name="clogin"
                        class="btn btn-primary"
                    >
                        Login
                    </button>
                </div>

            </form>

            <hr>

            <p class="text-center mb-0">
                Belum memiliki akun?
                <a href="registrasi.php">Daftar sekarang</a>
            </p>

        </div>

    </div>

</div>

<script src="assets/js/adminlte.js"></script>

</body>
</html>
