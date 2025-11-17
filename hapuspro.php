
<?php
include 'koneksiuser.php';

if (!isset($_GET['id'])) {
    die('Error: ID pesanan tidak ditemukan');
}

$id= $_GET['id'];

// Hapus produk berdasarkan id
$query = "DELETE FROM produk WHERE id = '$id'";
$result = mysqli_query($koneksi, $query);

if ($result) {
    header('Location: daftarproduk.php');
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($koneksi);
}
?>
