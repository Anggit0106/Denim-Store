
<?php
session_start();
error_reporting(0);

// Jika sudah login, arahkan sesuai role
if (isset($_SESSION['admin'])) {
    header("Location: ./admin/");
    exit;
}

if (isset($_SESSION['pelanggan'])) {
    header("Location: ./pelanggan/");
    exit;
}

// Memanggil konfigurasi database
require_once 'config.php';
$db = new Database();

$pesan = '';
$jenis_pesan = '';

if (isset($_POST['daftar'])) {

    // Mengambil data dari form
    $nama = trim($_POST['nama'] ?? '');
    $tuser = trim($_POST['tuser'] ?? '');
    $tpass = $_POST['tpass'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    // Validasi data kosong
    if ($nama === '' || $tuser === '' || $tpass === '' || $konfirmasi === '') {

        $pesan = "Semua kolom wajib diisi!";
        $jenis_pesan = "danger";

    } elseif ($tpass !== $konfirmasi) {

        $pesan = "Konfirmasi password tidak sesuai!";
        $jenis_pesan = "danger";

    } elseif (strlen($tpass) < 6) {

        $pesan = "Password minimal 6 karakter!";
        $jenis_pesan = "danger";

    } else {

        // Memeriksa username sudah digunakan atau belum
        $cek_user = $db->countWhere("users", [
            'user' => $tuser
        ]);

        if ($cek_user > 0) {

            $pesan = "Username sudah digunakan! Silakan pilih username lain.";
            $jenis_pesan = "danger";

        } else {

            // Menyimpan akun pelanggan baru
            $data_pelanggan = [
                'nama' => $nama,
                'user' => $tuser,
                'pass' => md5($tpass),
                'role' => 'pelanggan'
            ];

            $simpan = $db->insert("users", $data_pelanggan);

            if ($simpan) {

                $pesan = "Pendaftaran berhasil! Silakan login menggunakan akun baru.";
                $jenis_pesan = "success";

            } else {

                $pesan = "Pendaftaran gagal! Periksa kembali data dan struktur tabel users.";
                $jenis_pesan = "danger";

            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi | DENIM STORE</title>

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
                Buat Akun Pelanggan Baru
            </p>

        </div>

        <div class="card-body login-card-body">

            <p class="login-box-msg">
                Silakan isi data untuk membuat akun
            </p>

            <?php if ($pesan !== ''): ?>

                <div class="alert alert-<?php echo $jenis_pesan; ?>">
                    <?php echo htmlspecialchars($pesan); ?>
                </div>

            <?php endif; ?>

            <form method="POST" action="">

                <!-- Nama Lengkap -->
                <div class="input-group mb-3">

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        placeholder="Nama Lengkap"
                        value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>"
                        required
                    >

                    <div class="input-group-text">
                        <span class="bi bi-person"></span>
                    </div>

                </div>

                <!-- Username -->
                <div class="input-group mb-3">

                    <input
                        type="text"
                        name="tuser"
                        class="form-control"
                        placeholder="Username"
                        value="<?php echo htmlspecialchars($_POST['tuser'] ?? ''); ?>"
                        required
                    >

                    <div class="input-group-text">
                        <span class="bi bi-person-badge"></span>
                    </div>

                </div>

                <!-- Password -->
                <div class="input-group mb-3">

                    <input
                        type="password"
                        name="tpass"
                        class="form-control"
                        placeholder="Password (minimal 6 karakter)"
                        required
                    >

                    <div class="input-group-text">
                        <span class="bi bi-lock"></span>
                    </div>

                </div>

                <!-- Konfirmasi Password -->
                <div class="input-group mb-3">

                    <input
                        type="password"
                        name="konfirmasi"
                        class="form-control"
                        placeholder="Konfirmasi Password"
                        required
                    >

                    <div class="input-group-text">
                        <span class="bi bi-lock-fill"></span>
                    </div>

                </div>

                <!-- Tombol Daftar -->
                <div class="d-grid">

                    <button
                        type="submit"
                        name="daftar"
                        class="btn btn-primary"
                    >
                        <i class="bi bi-person-plus"></i>
                        Daftar Sekarang
                    </button>

                </div>

            </form>

            <hr>

            <p class="text-center mb-0">

                Sudah memiliki akun?

                <a href="index.php">
                    Login sekarang
                </a>

            </p>

        </div>

    </div>

</div>

<script src="assets/js/adminlte.js"></script>

</body>
</html>
