<?php
include 'koneksiuser.php';

// Ambil semua pesanan dari database
$query = "SELECT * FROM pesanan ORDER BY tanggal DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pesanan - Admin</title>
<style>
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
    }

    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: url("https://www.fastpay.co.id/blog/wp-content/uploads/2019/10/24.-6-Tips-Menata-Warung-Sembako-Kecil-Agar-Lebih-Menarik-Pembeli.jpg") no-repeat center center/cover;
      color: #333;
    }

    /* ====== HEADER / NAVBAR ====== */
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
      letter-spacing: 1px;
      white-space: nowrap;
    }

    .menu {
      display: flex;
      gap: 15px;
      transition: max-height 0.3s ease;
    }

    .menu a {
      color: white;
      text-decoration: none;
      font-size: 1.6rem;
      font-weight: 600;
      padding: 18px 28px;
      border-radius: 10px;
      transition: 0.3s;
      white-space: nowrap;
      margin-right :30px;
    }

    .menu a:hover,
    .menu a.active {
      color: #00bfff;
      background-color: rgba(255,255,255,0.1);
      text-shadow: 0 0 5px rgba(0, 191, 255, 0.6);
    }

    /* ====== HAMBURGER ====== */
    .hamburger {
      display: none;
      flex-direction: column;
      cursor: pointer;
      gap: 7px;
    }

    .hamburger span {
      background-color: white;
      height: 5px;
      width: 35px;
      border-radius: 3px;
      transition: all 0.3s ease;
    }

    .hamburger.active span:nth-child(1) {
      transform: rotate(45deg) translate(7px, 7px);
    }

    .hamburger.active span:nth-child(2) {
      opacity: 0;
    }

    .hamburger.active span:nth-child(3) {
      transform: rotate(-45deg) translate(7px, -7px);
    }

    /* ====== MAIN CONTENT ====== */
    main {
      flex: 1;
      max-width: 1200px;
      width: calc(100% - 80px);
      margin: 80px auto;
      background: white;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.2);
      text-align: center;
    }

    main h2 {
      color: #004080;
      margin-bottom: 25px;
      font-size: 2.2rem;
    }

    /* ====== TABLE ====== */
    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    thead {
      background-color: #004080;
      color: white;
    }

    th, td {
      padding: 14px 18px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    tbody tr:hover {
      background-color: #f9f9f9;
    }

    img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 8px;
    }

    /* ====== TOMBOL TAMBAH ====== */
    .tambah-container {
      margin-top: 20px;
      display: flex;
      justify-content: flex-start;
    }

    .button {
      display: inline-block;
      background: #e74c3c;
      color: white;
      padding: 12px 25px;
      text-decoration: none;
      border-radius: 8px;
      font-size: 18px;
      transition: background 0.3s;
    }

    .button:hover {
      background: #c0392b;
    }

    /* ====== FOOTER ====== */
    footer {
      background-color: #004080;
      padding: 15px 0;
      color: white;
      text-align: center;
      font-size: 14px;
      width: 100%;
    }

    /* ====== RESPONSIVE ====== */
    @media (max-width: 1024px) {
      header {
        padding: 20px;
        flex-wrap: wrap;
      }

      header h1 {
        font-size: 2.2rem;
      }

      .menu {
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
      }

      .menu a {
        font-size: 1.4rem;
        padding: 15px 20px;
      }
    }

    @media (max-width: 768px) {
      .hamburger {
        display: flex;
      }

      .menu {
        position: absolute;
        top: 90px;
        right: 0;
        background-color: #004080;
        flex-direction: column;
        align-items: flex-start;
        width: 100%;
        max-height: 0;
        overflow: hidden;
      }

      .menu.show {
        max-height: 400px;
        padding: 15px 0;
      }

      .menu a {
        display: block;
        width: 100%;
        padding: 20px 30px;
        font-size: 1.3rem;
      }

      main {
        width: 90%;
        padding: 20px;
      }

      table {
        font-size: 14px;
      }

      img {
        width: 60px;
        height: 60px;
      }
    }
   </style>
</head>


<body>
   <header>
    <h1> Pakde Mart Admin</h1>
    <div class="hamburger" id="hamburger">
      <span></span>
      <span></span>
      <span></span>
    </div>
    <div class="menu" id="menu">
      <a href="utama.php">Beranda</a>
      <a href="daftarproduk.php" class="active">Data Produk</a>
      <a href="pesanan.php">Pesanan</a>
      <a href="laporan.php">Laporan</a>
      <a href="logout.php">Logout</a>
    </div>
  </header>


  <main>
    <h2>pesanan masuk</h2>
 <tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <table class="tabel-pesanan">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Nama Penerima</th>
                        <th>No Rekening</th>
                   
                        <th>Alamat</th>
                        <th>Aksi</th>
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
                            <td><?= htmlspecialchars($row['metode']) ?></td>
                            <td><?= htmlspecialchars($row['nama_penerima']) ?></td>
                            <td><?= htmlspecialchars($row['no_rekening']) ?></td>

                            <td><?= htmlspecialchars($row['alamat']) ?></td>
                            <td>
                               <a href="hapus.php?id_pesanan=<?= urlencode($row['id_pesanan']) ?>" class="btn-hapus" onclick="return confirm('Yakin hapus pesanan ini?')">🗑️ Hapus</a>

                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="kosong">Belum ada pesanan masuk 💤</p>
        <?php endif; ?>
    </div>

</body>
</html>
