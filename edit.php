<?php
session_start();
include "koneksiuser.php";

// Cek admin dah login belum 
if (!isset($_SESSION['Email'])) {
    header("Location: index.php");
    exit();
}

// cari id 
if (!isset($_GET['id'])) {
    die("ID produk tidak ditemukan!");
}

$id = $_GET['id'];

// Ambil datanya 
$query = "SELECT * FROM produk WHERE id = $id";
$result = mysqli_query($koneksi, $query);
$produk = mysqli_fetch_assoc($result);

if (!$produk) {
    die("Produk tidak ditemukan!");
}

// kalau di sbmit
if (isset($_POST['update'])) {
    $nama = $_POST['Nama_produk'];
    $harga = $_POST['Harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    // gambar
    $gambar = $produk['Gambar']; // default: gambar lama
    if ($_FILES['Gambar']['name'] != "") {
        $file_name = $_FILES['Gambar']['name'];
        $tmp_name = $_FILES['Gambar']['tmp_name'];
        $target_dir = "uploads/" . $file_name;

        if (move_uploaded_file($tmp_name, $target_dir)) {
            $gambar = $file_name;
        }
    }

    $update = "UPDATE produk SET 
                Nama_produk='$nama', 
                Harga_Satuan='$harga', 
                stok='$stok', 
                deskripsi='$deskripsi',
                Gambar='$gambar'
               WHERE id = $id";

    if (mysqli_query($koneksi, $update)) {
        echo "<script>alert('Produk berhasil diperbarui');window.location='daftarproduk.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui produk');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f8;
            color: #333;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #004080;
            color: white;
            padding: 15px 30px;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #004080;
            margin-bottom: 20px;
        }

        form label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        form input[type="text"],
        form input[type="number"],
        form textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        form input[type="file"] {
            margin-top: 5px;
        }

        .gambar-preview {
            margin-top: 10px;
            text-align: center;
        }

        .gambar-preview img {
            width: 150px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .btn-group {
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
        }

        .btn-group button,
        .btn-group a {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            color: white;
        }

        .btn-save {
            background-color: #004080;
        }

        .btn-save:hover {
            background-color: #0055aa;
        }

        .btn-cancel {
            background-color: #999;
        }

        .btn-cancel:hover {
            background-color: #777;
        }

        @media (max-width: 600px) {
            .btn-group {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>

<header> Edit Produk</header>

<div class="container">
    <h2>Edit Data Produk</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Nama Produk</label>
        <input type="text" name="Nama_produk" value="<?= htmlspecialchars($produk['Nama_produk']) ?>" required>

        <label>Harga</label>
        <input type="number" name="Harga" value="<?= htmlspecialchars($produk['Harga_Satuan']) ?>" required>

        <label>Stok</label>
        <input type="number" name="stok" value="<?= htmlspecialchars($produk['stok']) ?>" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4" required><?= htmlspecialchars($produk['deskripsi']) ?></textarea>

        <label>Gambar Produk</label>
        <input type="file" name="Gambar">
        <div class="gambar-preview">
            <p>Gambar saat ini:</p>
            <img src="uploads/<?= $produk['Gambar'] ?>" alt="Gambar Produk">
        </div>

        <div class="btn-group">
            <button type="submit" name="update" class="btn-save">Simpan Perubahan</button>
            <a href="admin_produk.php" class="btn-cancel">Batal</a>
        </div>
    </form>
</div>

</body>
</html>
