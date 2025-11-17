<?php
session_start();

if (!isset($_SESSION['Email'])) {
    header("Location: index.php");
    exit();
}
$userEmail = $_SESSION['Email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard - Pakde Mart</title>
  <style>
    /* ===== Struktur dasar ===== */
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
      background: url("https://www.fastpay.co.id/blog/wp-content/uploads/2019/10/24.-6-Tips-Menata-Warung-Sembako-Kecil-Agar-Lebih-Menarik-Pembeli.jpg") 
        no-repeat center center/cover;
      color: #333;
    }

    /* ===== HEADER ===== */
    header {
      width: 100%;
      background-color: #004080;
      padding: 25px 50px;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.2);
      position: relative;
      z-index: 10;
    }

    header h2 {
      margin: 0;
      font-size: 2.5rem;
      letter-spacing: 1px;
    }

    .menu {
      display: flex;
      gap: 25px;
      transition: max-height 0.3s ease;
     
    }

    .menu a {
      color: white;
      text-decoration: none;
      font-size: 1.4rem;
      font-weight: 600;
      padding: 15px 25px;
      border-radius: 10px;
      transition: 0.3s;
       margin-right :30px;
    }

    .menu a:hover {
      color: #00bfff;
      text-shadow: 0 0 5px rgba(0, 191, 255, 0.6);
      background-color: rgba(255,255,255,0.1);
    }

    /* ===== HAMBURGER MENU ===== */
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

    /* ===== MAIN CONTENT ===== */
    main {
      flex: 1;
      max-width: 1100px;
      width: 90%;
      margin: 80px auto;
      background: white;
      padding: 60px 20px;
      border-radius: 15px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.2);
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
      
    }

    main h1 {
      margin-bottom: 20px;
      color: #004080;
      font-size: 2.5rem;
    }

    main p {
      font-size: 1.4rem;
      line-height: 1.8;
    }

    /* ===== FOOTER ===== */
    footer {
      background-color: #004080;
      padding: 15px 0;
      color: white;
      text-align: center;
      font-size: 14px;
      width: 100%;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
      header {
        padding: 20px;
      }

      header h2 {
        font-size: 2rem;
      }

      .menu {
        position: absolute;
        top: 80px;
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

      .hamburger {
        display: flex;
      }
    }
  </style>
</head>
<body>
  <header>
    <h2>PAKDE MART</h2>
    <div class="hamburger" id="hamburger">
      <span></span>
      <span></span>
      <span></span>
    </div>
    <div class="menu" id="menu">
      <a href="utama.php">Beranda</a>
      <a href="daftarproduk.php">Data Produk</a>
      <a href="pesanan.php">Pesanan</a>
      <a href="laporan.php">Laporan</a>
      <a href="logout.php">Logout</a>
    </div>
  </header>

  <main>
    <h1>Selamat Datang, di Pakde Mart!</h1>
    <p>Ingin cek tokomu? dan pesananmu? Semua bisa.</p>
  </main>

  <footer>
    &copy; 2025 Pakde Mart. All rights reserved.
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
