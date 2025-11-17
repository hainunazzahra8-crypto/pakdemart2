<?php
include 'koneksiuser.php';

// Ambil data pesanan & hitung total penjualan
$query = "SELECT * FROM pesanan ORDER BY tanggal DESC";
$result = mysqli_query($koneksi, $query);

$total_penjualan = 0;
while($row_total = mysqli_fetch_assoc($result)) {
    $total_penjualan += $row_total['total_harga'];
}
mysqli_data_seek($result, 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: url("https://www.fastpay.co.id/blog/wp-content/uploads/2019/10/24.-6-Tips-Menata-Warung-Sembako-Kecil-Agar-Lebih-Menarik-Pembeli.jpg") no-repeat center center/cover;
        }

        /* ===== HEADER ===== */
        header {
            background-color: #004080;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 50px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            position: relative;
        }

        header h2 {
            margin: 0;
            font-size: 2rem;
            font-weight: 800;
        }

        nav {
            display: flex;
            gap: 25px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 1.2rem;
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 10px;
            transition: 0.3s;
            white-space: nowrap;
        }

        nav a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #00bfff;
        }

        /* ===== HAMBURGER ===== */
        .menu-toggle {
            display: none;
            flex-direction: column;
            justify-content: center;
            cursor: pointer;
        }

        .menu-toggle span {
            background: white;
            height: 3px;
            width: 25px;
            margin: 4px 0;
            transition: 0.3s;
        }

        @media (max-width: 900px) {
            nav {
                display: none;
                flex-direction: column;
                background-color: #004080;
                position: absolute;
                top: 100%;
                right: 0;
                width: 100%;
                text-align: center;
                padding: 20px 0;
            }

            nav.active {
                display: flex;
            }

            .menu-toggle {
                display: flex;
            }

            nav a {
                display: block;
                padding: 15px 0;
                font-size: 1.2rem;
            }

            header {
                flex-direction: row;
                align-items: center;
            }
        }

        /* ===== CONTAINER ===== */
        .container {
            max-width: 1100px;
            width: 90%;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            text-align: center;
        }

        h1 {
            color: #004080;
            margin-bottom: 20px;
            font-size: 1.8rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
            font-size: 0.95rem;
        }

        th {
            background-color: #3aafa9;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .total {
            text-align: right;
            font-weight: bold;
            margin-top: 20px;
            font-size: 1.1rem;
        }

        .btn-print {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #3aafa9;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 1rem;
            transition: 0.3s;
        }

        .btn-print:hover {
            background-color: #2b7a78;
        }

        footer {
            background-color: #004080;
            color: white;
            text-align: center;
            padding: 15px 0;
            font-size: 14px;
            margin-top: auto;
        }
    </style>
</head>
<body>
    <header>
        <h2>PAKDE MART</h2>
        <div class="menu-toggle" onclick="document.querySelector('nav').classList.toggle('active')">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <nav>
            <a href="utama.php">Beranda</a>
            <a href="daftarproduk.php">Data Produk</a>
            <a href="pesanan.php">Pesanan</a>
            <a href="laporan.php">Laporan</a>
            <a href="#">Logout</a>
        </nav>
    </header>

    <div class="container">
        <h1>Laporan Penjualan</h1>

        <?php if(mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Nama Pembeli</th>
                    <th>Alamat</th>
                    <th>Metode</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['Nama_produk']) ?></td>
                    <td>Rp <?= number_format($row['Harga_Satuan'], 0, ',', '.') ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                    <td><?= htmlspecialchars($row['nama_penerima']) ?></td>
                    <td><?= htmlspecialchars($row['alamat']) ?></td>
                    <td><?= htmlspecialchars($row['metode']) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <p class="total">💰 Total Penjualan: Rp <?= number_format($total_penjualan, 0, ',', '.') ?></p>
        <a href="#" class="btn-print" onclick="window.print()">🖨️ Cetak Laporan</a>
        <?php else: ?>
            <p style="text-align:center; color:#888;">Belum ada penjualan 😴</p>
        <?php endif; ?>
    </div>

    <footer>
        &copy; 2025 Pakde Mart. All rights reserved.
    </footer>
</body>
</html>
