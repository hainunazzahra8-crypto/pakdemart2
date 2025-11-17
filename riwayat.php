<?php
session_start();
include 'koneksiuser.php'; // koneksi ke database

// 🟩 Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    $belum_login = true;
    $riwayat = [];
} else {
    $belum_login = false;
    $id_user = $_SESSION['id_user'];

    // Debug (nanti bisa kamu buka di Inspect -> Sources -> lihat HTML comment)
    echo "<!-- DEBUG: ID_USER = $id_user -->";

    // 🟦 Query ambil data pesanan user
    $query = "SELECT * FROM pesanan WHERE id_user = ? ORDER BY tanggal DESC";
    $stmt = mysqli_prepare($koneksi, $query);

    if (!$stmt) {
        die("Gagal mempersiapkan query: " . mysqli_error($koneksi));
    }

    mysqli_stmt_bind_param($stmt, 'i', $id_user);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $num_rows = mysqli_num_rows($result);
    echo "<!-- DEBUG: JUMLAH DATA = $num_rows -->";

    $riwayat = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $tanggal = $row['tanggal'];

        if (!isset($riwayat[$tanggal])) {
            $riwayat[$tanggal] = [
                'status' => $row['status'],
                'nama_penerima' => $row['nama_penerima'],
                'alamat' => $row['alamat'],
                'metode' => $row['metode'],
                'no_rekening' => $row['no_rekening'],
                'produk' => [],
                'total_harga' => 0
            ];
        }

        // pastikan nama kolom sesuai dengan database (case sensitive)
        $riwayat[$tanggal]['produk'][] = [
            'Nama_produk' => $row['Nama_produk'],
            'Harga_Satuan' => $row['Harga_Satuan'],
            'jumlah' => $row['jumlah'],
            'total_harga' => $row['total_harga']
        ];

        $riwayat[$tanggal]['total_harga'] += $row['total_harga'];
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0; padding: 0; box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: url("https://www.fastpay.co.id/blog/wp-content/uploads/2019/10/24.-6-Tips-Menata-Warung-Sembako-Kecil-Agar-Lebih-Menarik-Pembeli.jpg")
            no-repeat center center/cover;
            color: #333;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 20px;
        }

        nav {
            position: fixed; top: 0; left: 0; right: 0;
            background-color: #0b1d3a;
            color: white;
            display: flex; justify-content: space-between; align-items: center;
            padding: 25px 70px;
            z-index: 999;
            box-shadow: 0 4px 15px rgba(0,0,0,0.25);
        }

        nav ul {
            list-style: none; display: flex; gap: 30px;
        }

        nav ul li a {
            color: white; text-decoration: none; font-weight: 600; font-size: 1.05rem;
            transition: 0.3s;
        }

        nav ul li a:hover {
            color: #ffc107;
            text-shadow: 0 0 10px rgba(255, 193, 7, 0.6);
        }

        .container {
            max-width: 900px; width: 100%;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            padding: 40px;
            margin-top: 120px;
        }

        h1 {
            text-align: center; font-size: 2.2rem; font-weight: 700; margin-bottom: 30px;
            color: #333;
        }

        .card {
            background: linear-gradient(145deg, #ffffff, #f0f0f0);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .status {
            font-weight: 600; padding: 5px 10px;
            border-radius: 20px; text-transform: uppercase;
            font-size: 0.9rem;
        }

        .status.pending { background: #fff3cd; color: #856404; }
        .status.completed { background: #d4edda; color: #155724; }
        .status.cancelled { background: #f8d7da; color: #721c24; }

        .produk-item {
            background: rgba(255,255,255,0.8);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .produk-item h3 {
            margin-bottom: 5px;
        }

        .total {
            font-size: 1.4rem;
            font-weight: 700;
            text-align: right;
            margin-top: 15px;
            color: #0b1d3a;
        }

        .no-data {
            text-align: center;
            color: #666;
            font-size: 1.1rem;
            padding: 50px 20px;
        }

        .no-data a {
            text-decoration: none;
            background: #0b1d3a;
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            margin-top: 10px;
            display: inline-block;
        }

        .no-data a:hover {
            background: #ffc107;
            color: black;
        }
    </style>
</head>
<body>
    <nav>
        <div class="logo">PAKDEMART</div>
        <ul>
            <li><a href="home.php">HOME</a></li>
            <li><a href="riwayat.php">Riwayat</a></li>
            <li><a href="wishlist.php">Wishlist</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <h1>Riwayat Pesanan Anda</h1>

        <?php if ($belum_login): ?>
            <div class="card">
                <div class="no-data">
                    Anda belum login 😅<br><br>
                    <a href="login.php">Login Sekarang</a>
                </div>
            </div>

        <?php elseif (empty($riwayat)): ?>
            <div class="card">
                <div class="no-data">Belum ada riwayat pesanan.</div>
            </div>

        <?php else: ?>
            <?php foreach ($riwayat as $tanggal => $data): ?>
                <div class="card">
                    <h2>Pesanan pada <?= htmlspecialchars(date('d M Y H:i', strtotime($tanggal))) ?></h2>
                    <p><strong>Status:</strong>
                        <span class="status <?= strtolower($data['status']) ?>">
                            <?= htmlspecialchars($data['status']) ?>
                        </span>
                    </p>
                    <p><strong>Nama Penerima:</strong> <?= htmlspecialchars($data['nama_penerima']) ?></p>
                    <p><strong>Alamat:</strong> <?= htmlspecialchars($data['alamat']) ?></p>
                    <p><strong>Metode Pembayaran:</strong> <?= htmlspecialchars($data['metode']) ?></p>
                    <p><strong>No. Rekening / E-Wallet:</strong> <?= htmlspecialchars($data['no_rekening']) ?></p>

                    <?php foreach ($data['produk'] as $p): ?>
                        <div class="produk-item">
                            <h3><?= htmlspecialchars($p['Nama_produk']) ?></h3>
                            <p>Harga Satuan: Rp <?= number_format($p['Harga_Satuan'], 0, ',', '.') ?></p>
                            <p>Jumlah: <?= htmlspecialchars($p['jumlah']) ?></p>
                            <p><strong>Subtotal: Rp <?= number_format($p['total_harga'], 0, ',', '.') ?></strong></p>
                        </div>
                    <?php endforeach; ?>

                    <div class="total">Total Bayar: Rp <?= number_format($data['total_harga'], 0, ',', '.') ?></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
