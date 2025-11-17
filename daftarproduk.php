<?php
session_start();
include "koneksiuser.php";

// Cek apakah admin sudah login
if (!isset($_SESSION['Email'])) {
    header("Location: index.php");
    exit();
}

// Ambil semua data produk dari database
$query = "SELECT * FROM produk ORDER BY id ASC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Data Produk - Admin Pakde Mart</title>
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
    <h2>Daftar Produk</h2>
    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Produk</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Deskripsi</th>
          <th>Gambar</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if(mysqli_num_rows($result) > 0): ?>
          <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= $row['Nama_produk'] ?></td>
              <td>Rp <?= number_format($row['Harga_Satuan'], 0, ',', '.') ?></td>
              <td><?= $row['stok'] ?></td>
              <td><?= $row['deskripsi'] ?></td>
              <td><img src="uploads/<?= $row['Gambar'] ?>" alt="<?= $row['Nama_produk'] ?>"></td>
              <td>
                <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="hapuspro.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" style="text-align:center">BELUM ADA DATA</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

    <div class="tambah-container">
      <a href="tambahp.php" class="button">Tambah</a>
    </div>
  </main>

  <footer>
    <p>&copy; 2025 Pakde Mart Admin Panel</p>
  </footer>

  <script>
    const hamburger = document.getElementById('hamburger');
    const menu = document.getElementById('menu');

    hamburger.addEventListener('click', () => {
      hamburger.classList.toggle('active');
      menu.classList.toggle('show');
    });
  </script>
</body>
</html>
