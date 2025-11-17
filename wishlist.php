<?php
session_start();
include 'koneksiuser.php'; // Koneksi ke database

// Pastikan user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php"); // Redirect ke login
    exit;
}

$id_user = $_SESSION['id_user'];

// Proses hapus item dari wishlist jika ada request POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    $hapus_id = (int)$_POST['hapus_id'];
    $query_hapus = "DELETE FROM keranjang WHERE id = ? AND id_user = ?";
    $stmt_hapus = mysqli_prepare($koneksi, $query_hapus);
    mysqli_stmt_bind_param($stmt_hapus, 'ii', $hapus_id, $id_user);
    mysqli_stmt_execute($stmt_hapus);
    mysqli_stmt_close($stmt_hapus);
    // Redirect untuk refresh halaman
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Query untuk ambil wishlist user
$query = "SELECT * FROM keranjang WHERE id_user = ? ORDER BY tanggal DESC";
$stmt = mysqli_prepare($koneksi, $query);
if (!$stmt) {
    die("Gagal mempersiapkan query: " . mysqli_error($koneksi));
}
mysqli_stmt_bind_param($stmt, 'i', $id_user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Ambil data wishlist
$wishlist = [];
while ($row = mysqli_fetch_assoc($result)) {
    $wishlist[] = $row;
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist Saya</title>
    <!-- Google Fonts untuk font yang keren -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Reset dasar */

       nav {
  position: fixed; /* biar selalu nempel di atas */
  top: 0;
  left: 0;
  right: 0;
  background-color: #0b1d3a;
  color: white;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 25px 70px;
  z-index: 999;
  box-shadow: 0 4px 15px rgba(0,0,0,0.25);
  margin: 0; /* pastikan ga ada jarak di atas */
}

nav ul {
  list-style: none;
  display: flex;
  gap: 30px;
}

nav ul li a {
  color: white;
  text-decoration: none;
  font-weight: 600;
  font-size: 1.05rem;
  transition: 0.3s;
}

nav ul li a:hover {
  color: #ffc107;
  text-shadow: 0 0 10px rgba(255, 193, 7, 0.6);
}

/* Container turunin jaraknya biar ga nempel navbar */
.container {
  max-width: 1000px;
  margin: 100px auto 0 auto; /* 🧱 turunin posisi container */
  background: rgba(255, 255, 255, 0.95);
  border-radius: 25px;
  box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
  backdrop-filter: blur(15px);
  padding: 40px;
  animation: slideIn 1.2s ease-out;
}

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
           background: url("https://www.fastpay.co.id/blog/wp-content/uploads/2019/10/24.-6-Tips-Menata-Warung-Sembako-Kecil-Agar-Lebih-Menarik-Pembeli.jpg") 
        no-repeat center center/cover;
            color: #333;
            min-height: 100vh;
            padding: 20px;
            animation: backgroundShift 10s ease-in-out infinite alternate;
        }

        @keyframes backgroundShift {
            0% { background-position: 0% 50%; }
            100% { background-position: 100% 50%; }
        }

        

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(50px) scale(0.9); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        h1 {
            text-align: center;
            font-size: 3rem;
            font-weight: 700;
            color: #4a4a4a;
            margin-bottom: 40px;
            text-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
            position: relative;
        }

        h1::after {
            content: '';
            display: block;
            width: 100px;
            height: 4px;
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            margin: 10px auto;
            border-radius: 2px;
        }

        .card {
            background: linear-gradient(145deg, #ffffff, #f8f9fa);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 30px;
            transition: all 0.4s ease;
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4);
            background-size: 400% 400%;
            animation: gradientShift 4s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .card:hover {
            transform: translateY(-10px) rotate(1deg);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.2);
        }

        .produk-item {
            display: flex;
            align-items: center;
            padding: 20px;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            gap: 20px;
            position: relative;
        }

        .produk-item:hover {
            background: rgba(255, 255, 255, 1);
            transform: scale(1.02);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
        }

        .produk-item img {
            width: 100px;
            height: 100px;
            border-radius: 15px;
            object-fit: cover;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease;
        }

        .produk-item img:hover {
            transform: rotate(5deg) scale(1.1);
        }

        .produk-item h3 {
            font-size: 1.4rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .produk-item p {
            font-size: 1rem;
            color: #666;
            margin-bottom: 5px;
            line-height: 1.5;
        }

        .produk-item .total {
            font-size: 1.2rem;
            font-weight: 700;
            color: #ff6b6b;
        }

        .btn {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            color: white;
            padding: 12px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            margin-left: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn:hover {
            background: linear-gradient(45deg, #218838, #17a2b8);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
        }

        .btn-danger {
            background: linear-gradient(45deg, #dc3545, #fd7e14);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
        }

        .btn-danger:hover {
            background: linear-gradient(45deg, #c82333, #e8590c);
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4);
        }

        .no-data {
            text-align: center;
            font-size: 1.5rem;
            font-weight: 600;
            color: #999;
            padding: 60px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        /* Responsivitas */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            h1 {
                font-size: 2.5rem;
            }
            .card {
                padding: 20px;
            }
            .produk-item {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            .produk-item img {
                width: 80px;
                height: 80px;
            }
            .btn {
                margin: 5px;
                padding: 10px 15px;
            }
        }
    </style>
</head>
<body>

<nav>
    <div class="logo">PAKDEMART</div>
    <ul>
        <li><a href="home.php">HOME</a></li>
      
        <li><a href="wishlist.php">Wishlist</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>


<div class="container">
    <h1>Wishlist Saya</h1>
    <?php if (empty($wishlist)): ?>
        <div class="card">
            <div class="no-data">Wishlist Anda kosong. Tambahkan produk favorit Anda!</div>
        </div>
    <?php else: ?>
        <?php foreach ($wishlist as $item): ?>
            <div class="card">
                <div class="produk-item">  
                    <img src="../login/uploads/<?= htmlspecialchars($item['gambar'] ?? 'default.png') ?>" alt="<?= htmlspecialchars($nama) ?>">
                 
                    <div style="flex: 1;">
                        <h3><?= htmlspecialchars($item['Nama_produk']) ?></h3>
                        <p>Harga Satuan: Rp <?= number_format($item['Harga_Satuan'], 0, ',', '.') ?></p>
                        <p>Jumlah: <?= htmlspecialchars($item['jumlah']) ?></p>
                        <p><strong>Total: Rp <?= number_format($item['total'], 0, ',', '.') ?></strong></p>
                        <p>Ditambahkan: <?= htmlspecialchars(date('d M Y H:i', strtotime($item['tanggal']))) ?></p>
                    </div>
                    <div>
                        <!-- Tombol Hapus -->
                        <form action="" method="POST" style="display: inline;">
                            <input type="hidden" name="hapus_id" value="<?= $item['id'] ?>">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Hapus dari wishlist?')">Hapus</button>
                        </form>
                        <!-- Tombol Tambah ke Cart (opsional, redirect ke halaman pembayaran/cart) -->
                        <a href="bayar.php?id=<?= $item['id'] ?>" class="btn">Tambah ke Cart</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>
