<?php
include 'koneksiuser.php';

if (!isset($_GET['id_pesanan'])) {
    die('Error: ID pesanan tidak ditemukan');
}

$id_pesanan = $_GET['id_pesanan'];

// Hapus produk berdasarkan id
$query = "DELETE FROM pesanan WHERE id_pesanan = '$id_pesanan'";
$result = mysqli_query($koneksi, $query);

if ($result) {
    header('Location: pesanan.php');
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($koneksi);
}
?>
