
<?php

$page = $_GET['page'] ?? 'dashboard';

switch ($page) {

    case 'dashboard':
        require_once 'dashboard.php';
        break;

    case 'produk':
        require_once 'produk.php';
        break;

    case 'produk-tambah':
        require_once 'produk_tambah.php';
        break;

    case 'produk-edit':
        require_once 'produk_edit.php';
        break;

    case 'produk-hapus':
        require_once 'produk_hapus.php';
        break;

    case 'pesanan':
        require_once 'pesanan.php';
        break;

    case 'pesanan-detail':
        require_once 'pesanan_detail.php';
        break;

    case 'pesanan-status':
        require_once 'pesanan_status.php';
        break;

    case 'pelanggan':
        require_once 'pelanggan.php';
        break;

    case 'pelanggan-detail':
        require_once 'pelanggan_detail.php';
        break;

    default:
        require_once 'dashboard.php';
        break;
}
?>
