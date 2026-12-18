
<?php

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("location: index.php?page=produk");
    exit;
}

$id = (int) $_GET['id'];

$data = $db->sql("SELECT * FROM products WHERE id = $id");

if (empty($data)) {
    header("location: index.php?page=produk");
    exit;
}

$produk = $data[0];

// Menghapus data produk
$db->del('products', [
    'id' => $id
]);

// Menghapus file gambar
if (!empty($produk['gambar'])) {

    $file = __DIR__ . '/../uploads/produk/' .
        basename($produk['gambar']);

    if (is_file($file)) {
        unlink($file);
    }
}

echo "<script>
    alert('Produk berhasil dihapus!');
    window.location='index.php?page=produk';
</script>";

exit;

?>
