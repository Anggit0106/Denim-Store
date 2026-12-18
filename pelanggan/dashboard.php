

<?php

// Mengambil jumlah produk aktif
$data_produk = $db->sql(
    "SELECT COUNT(*) AS total
     FROM products
     WHERE status = 'aktif'"
);

// Mengambil jumlah pesanan pelanggan
$user_id = (int) $_SESSION['user_id'];

$data_pesanan = $db->sql(
    "SELECT COUNT(*) AS total
     FROM orders
     WHERE user_id = $user_id"
);

$total_produk = $data_produk[0]['total'] ?? 0;
$total_pesanan = $data_pesanan[0]['total'] ?? 0;

?>


<!-- UCAPAN SELAMAT DATANG -->
<div class="card card-primary card-outline mb-4">
    <div class="card-body">
        <h4 class="fw-bold">
    Selamat Datang, Pelanggan!
</h4>

        <p class="mb-3">
            Temukan koleksi fashion denim favoritmu dan pelajari
            cara merawat denim agar tetap awet dan nyaman digunakan.
        </p>

        <a href="index.php?page=produk" class="btn btn-primary">
            <i class="bi bi-shop"></i> Lihat Koleksi Produk
        </a>
    </div>
</div>

<!-- INFORMASI PELANGGAN -->
<div class="row">

    <div class="col-lg-6 col-12">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3><?php echo $total_produk; ?></h3>
                <p>Produk Tersedia</p>
            </div>
            <div class="small-box-icon">
                <i class="bi bi-box-seam"></i>
            </div>
            <a href="index.php?page=produk" class="small-box-footer">
                Lihat Produk
                <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-6 col-12">
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3><?php echo $total_pesanan; ?></h3>
                <p>Pesanan Saya</p>
            </div>
            <div class="small-box-icon">
                <i class="bi bi-cart-check"></i>
            </div>
            <a href="index.php?page=pesanan-saya" class="small-box-footer">
                Lihat Pesanan
                <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>

</div>

<!-- ARTIKEL EDUKASI DENIM -->
<div class="row mt-4">

    <div class="col-12">
        <h4 class="fw-bold mb-1">
            <i class="bi bi-book-half"></i>
            Mengenal Dunia Denim
        </h4>

        <p class="text-secondary">
            Pelajari lebih lanjut tentang bahan denim dan cara merawatnya.
        </p>
    </div>

    <!-- ARTIKEL 1: CARA MERAWAT DENIM -->
    <div class="col-lg-6 col-12 mb-4">

        <div class="card h-100 shadow-sm">

            <div class="card-header">
                <h5 class="card-title fw-bold">
                    <i class="bi bi-stars text-primary"></i>
                    Cara Merawat Denim
                </h5>
            </div>

            <div class="card-body">

                <p>
                    Denim yang dirawat dengan benar dapat bertahan lebih
                    lama dan tetap terlihat menarik. Berikut beberapa
                    tips sederhana untuk merawat pakaian denim:
                </p>

                <div class="mb-3">
                    <h6 class="fw-bold">
                        <i class="bi bi-droplet text-primary"></i>
                        1. Jangan terlalu sering mencuci
                    </h6>
                    <p class="text-secondary">
                        Cuci denim ketika memang sudah kotor atau perlu
                        dibersihkan agar warna dan serat kain lebih terjaga.
                    </p>
                </div>

                <div class="mb-3">
                    <h6 class="fw-bold">
                        <i class="bi bi-water text-primary"></i>
                        2. Gunakan air dingin
                    </h6>
                    <p class="text-secondary">
                        Air dingin membantu mengurangi risiko warna denim
                        cepat memudar saat proses pencucian.
                    </p>
                </div>

                <div class="mb-3">
                    <h6 class="fw-bold">
                        <i class="bi bi-sun text-primary"></i>
                        3. Hindari sinar matahari langsung
                    </h6>
                    <p class="text-secondary">
                        Jemur denim di tempat teduh dengan sirkulasi udara
                        yang baik untuk membantu menjaga warnanya.
                    </p>
                </div>

                <div class="mb-0">
                    <h6 class="fw-bold">
                        <i class="bi bi-box text-primary"></i>
                        4. Simpan dengan rapi
                    </h6>
                    <p class="text-secondary mb-0">
                        Lipat atau gantung pakaian denim di tempat yang
                        kering agar tidak lembap dan berjamur.
                    </p>
                </div>

            </div>

        </div>

    </div>

    <!-- ARTIKEL 2: JENIS KAIN DENIM -->
    <div class="col-lg-6 col-12 mb-4">

        <div class="card h-100 shadow-sm">

            <div class="card-header">
                <h5 class="card-title fw-bold">
                    <i class="bi bi-layers text-primary"></i>
                    Mengenal Jenis Kain Denim
                </h5>
            </div>

            <div class="card-body">

                <p>
                    Kain denim memiliki beberapa jenis dengan karakteristik
                    dan tingkat kenyamanan yang berbeda. Berikut beberapa
                    jenis denim yang umum ditemukan:
                </p>

                <div class="mb-3">
                    <h6 class="fw-bold">1. Raw Denim</h6>
                    <p class="text-secondary">
                        Denim yang belum melalui proses pencucian setelah
                        pewarnaan sehingga memiliki warna lebih pekat dan
                        karakter yang dapat berubah seiring pemakaian.
                    </p>
                </div>

                <div class="mb-3">
                    <h6 class="fw-bold">2. Selvedge Denim</h6>
                    <p class="text-secondary">
                        Denim dengan tepian kain yang ditenun khusus agar
                        tidak mudah terurai. Umumnya dikenal melalui
                        tepian kain yang rapi.
                    </p>
                </div>

                <div class="mb-3">
                    <h6 class="fw-bold">3. Stretch Denim</h6>
                    <p class="text-secondary">
                        Denim yang dicampur serat elastis sehingga lebih
                        fleksibel dan nyaman mengikuti gerakan tubuh.
                    </p>
                </div>

                <div class="mb-0">
                    <h6 class="fw-bold">4. Washed Denim</h6>
                    <p class="text-secondary mb-0">
                        Denim yang telah melalui proses pencucian atau
                        finishing untuk menghasilkan tampilan warna
                        dan tekstur tertentu.
                    </p>
                </div>

            </div>

        </div>

    </div>

</div>

<!-- PENUTUP -->
<div class="card bg-light border-0 mb-4">
    <div class="card-body text-center">
        <h5 class="fw-bold">Love Your Denim, Wear It Longer!</h5>
        <p class="text-secondary mb-0">
            Pilih denim favoritmu, rawat dengan baik, dan nikmati
            gaya yang selalu menarik setiap hari.
        </p>
    </div>
</div>
