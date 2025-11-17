<?php
session_start();
include "koneksiuser.php";


if (!isset($_SESSION['Email'])) {
    header("Location: index.php");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $Nama = mysqli_real_escape_string($koneksi, $_POST['Nama']);
    $harga_satuan = (int) $_POST['harga']; 
    $stok = (int) $_POST['stok'];
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $folder = "uploads/";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $nama_file_baru = time() . "_" . $gambar;
    $path_file = $folder . $nama_file_baru;

    if (move_uploaded_file($tmp, $path_file)) {
        $query_insert = "INSERT INTO produk (Nama_produk, Harga_Satuan, stok, deskripsi, Gambar) 
                         VALUES ('$Nama', '$harga_satuan', '$stok', '$deskripsi', '$nama_file_baru')";
        $insert = mysqli_query($koneksi, $query_insert);

        if ($insert) {
            echo "<script>alert('Produk berhasil ditambahkan!'); window.location='daftarproduk.php';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan produk: " . mysqli_error($koneksi) . "');</script>";
        }
    } else {
        echo "<script>alert('Gagal mengupload gambar!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Pakde Mart</title>
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url("https://www.fastpay.co.id/blog/wp-content/uploads/2019/10/24.-6-Tips-Menata-Warung-Sembako-Kecil-Agar-Lebih-Menarik-Pembeli.jpg") no-repeat center center/cover;
        }

        header {
            width: 100%;
            background-color: #004080;
            padding: 30px 60px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            position: relative;
        }

        header h1 {
            margin: 0;
            font-size: 2.8rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        nav {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 1.4rem;
            font-weight: 700;
            padding: 15px 25px;
            border-radius: 12px;
            transition: 0.3s;
            white-space: nowrap; /* ✅ Biar Logout gak kepotong */
            margin-right:40px;
        }

        nav a:hover {
            color: #00bfff;
            background-color: rgba(255,255,255,0.1);
        }

       
        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding: 60px 20px;
        }

        h2 {
            color: #ffffff;
            font-size: 2.3rem;
            margin-bottom: 25px;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.6);
        }

        form {
            background-color: white;
            padding: 30px 35px;
            border-radius: 15px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
            font-size: 1rem;
        }

        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }

        input[type="file"] {
            margin-top: 5px;
            font-size: 16px;
        }

        button {
            margin-top: 25px;
            padding: 12px 20px;
            background-color: #004080;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.2rem;
            width: 100%;
            font-weight: 700;
        }

        button:hover {
            background-color: #0059b3;
        }

    
        footer {
            background-color: #004080;
            color: white;
            text-align: center;
            padding: 15px 0;
            font-size: 15px;
            margin-top: auto;
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                align-items: flex-start;
                padding: 20px;
            }

            header h1 {
                font-size: 2rem;
                margin-bottom: 10px;
            }

            nav {
                flex-wrap: wrap;
                gap: 12px;
            }

            nav a {
                font-size: 1.2rem;
                padding: 12px 18px;
            }

            form {
                width: 90%;
                padding: 20px;
            }

            h2 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Pakde Mart </h1>
        <nav>
            <a href="utama.php">Beranda</a>
            <a href="daftarproduk.php">Data Produk</a>
            <a href="pesanan.php">Pesanan</a>
            <a href="laporan.php">Laporan</a>
            <a href="#">Logout</a>
        </nav>
    </header>

    <main>
        <h2>Tambah Produk</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <label for="Nama">Nama Produk</label>
            <input type="text" name="Nama" id="Nama" required>

            <label for="harga">Harga</label>
            <input type="number" name="harga" id="Harga_Satuan" required>

            <label for="stok">Stok</label>
            <input type="number" name="stok" id="stok" required>

            <label for="deskripsi">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="4" required></textarea>

            <label for="gambar">Gambar Produk</label>
            <input type="file" name="gambar" id="gambar" accept="image/*" required>

            <button type="submit">Tambah Produk</button>
        </form>
    </main>

    <footer>
        <p>&copy; 2025 Pakde Mart Admin Panel</p>
    </footer>
</body>
</html>
