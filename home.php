<?php
session_start();
include 'koneksiuser.php';

// Pastikan user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php"); 
    exit;
}

$id_user = $_SESSION['id_user'];

// Proses tambah ke keranjang
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_keranjang'])) {
    $id_produk = (int)$_POST['id_produk'];
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['Nama_produk']);
    $harga_satuan = (float)$_POST['Harga_Satuan'];
    $gambar = mysqli_real_escape_string($koneksi, $_POST['Gambar']);
    $jumlah = 1;
    $total = $harga_satuan * $jumlah;
    $tanggal = date('Y-m-d H:i:s');

    // Cek apakah produk sudah ada di keranjang
    $cek_query = "SELECT id_produk FROM keranjang WHERE id_produk = ? AND id_user = ?";
    $stmt_cek = mysqli_prepare($koneksi, $cek_query);
    mysqli_stmt_bind_param($stmt_cek, 'ii', $id_produk, $id_user);
    mysqli_stmt_execute($stmt_cek);
    mysqli_stmt_store_result($stmt_cek);

    if (mysqli_stmt_num_rows($stmt_cek) > 0) {
    // produk sudah ada → tambah jumlah
    $update_query = "UPDATE keranjang SET jumlah = jumlah + 1, total = total + ? WHERE id_produk = ? AND id_user = ?";
    $stmt_update = mysqli_prepare($koneksi, $update_query);
    mysqli_stmt_bind_param($stmt_update, 'dii', $harga_satuan, $id_produk, $id_user);
    mysqli_stmt_execute($stmt_update);
    mysqli_stmt_close($stmt_update);
} else {
    // produk belum ada → insert baru
    $insert_query = "INSERT INTO keranjang (id_produk, id_user, Nama_produk, Harga_Satuan, jumlah, total, Gambar, tanggal)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt_insert = mysqli_prepare($koneksi, $insert_query);
    mysqli_stmt_bind_param($stmt_insert, 'iisidsss', $id_produk, $id_user, $nama_produk, $harga_satuan, $jumlah, $total, $gambar, $tanggal);
    mysqli_stmt_execute($stmt_insert);
    mysqli_stmt_close($stmt_insert);
}

    mysqli_stmt_close($stmt_cek);

    header("Location: wishlist.php");
    exit;
}

$produk = mysqli_query($koneksi, "SELECT * FROM produk");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home - PAKDEMART</title>
    <style>
        * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
          font-family: "Poppins", sans-serif;
        }

        body {
          background-color: #f5f7fa;
          color: #222;
          background: url("https://www.fastpay.co.id/blog/wp-content/uploads/2019/10/24.-6-Tips-Menata-Warung-Sembako-Kecil-Agar-Lebih-Menarik-Pembeli.jpg") 
        no-repeat center center/cover;
        }

        /* === NAVBAR === */
        nav {
          background-color: #0b1d3a;
          color: white;
          display: flex;
          justify-content: space-between;
          align-items: center;
          padding: 15px 60px;
          position: sticky;
          top: 0;
          z-index: 10;
        }

        .logo {
          font-weight: 700;
          font-size: 20px;
          letter-spacing: 1px;
        }

        nav ul {
          list-style: none;
          display: flex;
          gap: 25px;
        }

        nav ul li a {
          color: white;
          text-decoration: none;
          font-weight: 500;
          transition: 0.3s;
        }

        nav ul li a:hover {
          color: #ffc107;
        }

        /* === HERO SECTION === */
        .hero {
          position: relative;
          height: 350px;
          background: url("warung.jpg") center/cover no-repeat;
          display: flex;
          align-items: center;
          justify-content: center;
          text-align: center;
          color: white;
        }

        .hero::before {
          content: "";
          position: absolute;
          inset: 0;
          background: rgba(0, 0, 0, 0.4); /* hitam transparan biar jelas, bukan putih */
        }

        .hero-text {
          position: relative;
          z-index: 2;
        }

        .hero-text h1 {
          font-size: 36px;
          margin-bottom: 10px;
          color: #fff;
        }

        .hero-text p {
          font-size: 18px;
          opacity: 0.9;
          color: #ddd;
        }

        /* === PRODUK SECTION === */
        .produk-section {
          padding: 60px 7%;
          text-align: center;
        }

        .produk-section h2 {
          color: #ffffffff;
          font-size: 28px;
          margin-bottom: 30px;
        }

        .produk-container {
          display: grid;
          grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
          gap: 25px;
        }

        .produk-card {
          background: white;
          border-radius: 10px;
          padding: 15px;
          box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
          transition: 0.3s ease;
          position: relative;
        }

        .produk-card:hover {
          transform: scale(1.03);
        }

        .produk-card img {
          width: 100%;
          height: 180px;
          object-fit: contain;
          border-radius: 8px;
        }

        .produk-card h3 {
          font-size: 18px;
          color: #ffffffff;
          margin: 12px 0 6px;
        }

        .produk-card p {
          color: #444;
          font-weight: 600;
        }

        /* === BUTTONS === */
        .btn-keranjang {
          background: #ffc107;
          color: #222;
          border: none;
          padding: 7px 12px;
          border-radius: 6px;
          font-weight: 600;
          cursor: pointer;
          position: absolute;
          top: 10px;
          right: 10px;
          transition: 0.3s;
        }

        .btn-keranjang:hover {
          background: #e0a800;
        }

        .btn-tambah {
          background: #0b1d3a;
          color: white;
          border: none;
          padding: 8px 12px;
          border-radius: 6px;
          font-weight: 500;
          cursor: pointer;
          transition: 0.3s;
        }

        .btn-tambah:hover {
          background: #003366;
        }
    </style>
</head>
<body>
<nav>
    <div class="logo">PAKDEMART</div>
    <ul>
        <li><a href="home.php">HOME</a></li>
       
        <li><a href="wishlist.php">Wishlist</a></li>
        <li><a href="kontak.php">contact</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<section class="hero">
    <div class="hero-text">
        <h1>Temukan Produk Unggulan Kami</h1>
        <p>Belanja mudah, cepat, dan aman 🚀</p>
    </div>
</section>

<section class="produk-section" id="produk">
    <h2>Produk Tersedia</h2>
    <div class="produk-container">
        <?php while($row = mysqli_fetch_assoc($produk)): ?>
            <div class="produk-card">
                <form action="" method="POST" style="position: absolute; top: 10px; right: 10px;">
                    <input type="hidden" name="id_produk" value="<?= $row['id']; ?>">
                    <input type="hidden" name="Nama_produk" value="<?= $row['Nama_produk']; ?>">
                    <input type="hidden" name="Harga_Satuan" value="<?= $row['Harga_Satuan']; ?>">
                    <input type="hidden" name="Gambar" value="<?= $row['Gambar']; ?>">
                    <button type="submit" name="tambah_keranjang" class="btn-keranjang">🛒 Keranjang</button>
                </form>

                <img src="../login/uploads/<?= $row['Gambar']; ?>" alt="<?= $row['Nama_produk']; ?>">
                <h3><?= $row['Nama_produk']; ?></h3>
                <p>Rp <?= number_format($row['Harga_Satuan'], 0, ',', '.'); ?></p>

                <form action="detailproduk.php" method="POST">
                    <input type="hidden" name="Nama_produk" value="<?= $row['Nama_produk']; ?>">
                    <input type="hidden" name="Harga_Satuan" value="<?= $row['Harga_Satuan']; ?>">
                    <input type="hidden" name="Gambar" value="<?= $row['Gambar']; ?>">
                    <button type="submit" class="btn-tambah">🛒 Tambah</button>
                </form>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<script>
const cards = document.querySelectorAll('.produk-card');
window.addEventListener('scroll', () => {
    const triggerBottom = window.innerHeight * 0.85;
    cards.forEach(card => {
        const cardTop = card.getBoundingClientRect().top;
        if(cardTop < triggerBottom) card.classList.add('show');
    });
});
</script>
</body>
</html>
