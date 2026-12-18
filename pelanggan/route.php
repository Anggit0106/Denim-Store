
<?php

switch ($page) {

    case 'dashboard':
        require_once 'dashboard.php';
        break;

    case 'produk':
        require_once 'produk.php';
        break;

    case 'produk-detail':
        require_once 'produk_detail.php';
        break;

    case 'checkout':
        require_once 'checkout.php';
        break;

    case 'pesanan-saya':
        require_once 'pesanan_saya.php';
        break;

    case 'pesanan-detail':
        require_once 'pesanan_detail.php';
        break;

    default:
        require_once 'dashboard.php';
        break;
}
?>
