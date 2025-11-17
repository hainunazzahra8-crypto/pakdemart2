<?php
session_start();

// --- koneksi ke database ---
include 'koneksiuser.php'; // pastikan file koneksiuser.php benar dan variabel $koneksi aktif

// --- inisialisasi pesan error/sukses ---
$errorMessage = "";
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan bersihkan input
    $nama = trim($_POST['nama']);
    
    $gmail = trim($_POST['gmail']);
    $password = trim($_POST['password']);
    $ulasan = trim($_POST['ulasan']);
    
    // Validasi input
    if (empty($nama) || empty($gmail) || empty($password) || empty($ulasan)) {
        $errorMessage = "Semua field wajib diisi.";
    } elseif (!filter_var($gmail, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = "Format email tidak valid.";
    } else {
        // Siapkan statement SQL
        $stmt = $koneksi->prepare("INSERT INTO user (Nama, Gmail,Password, ulasan) VALUES (?, ?, ?,?)");
        if ($stmt) {
            // Bind parameter (3 parameter = 'sss')
            $stmt->bind_param("sss", $nama, $gmail, $ulasan);

            // Eksekusi query
            if ($stmt->execute()) {
                $successMessage = "Ulasan Anda berhasil disimpan!";
            } else {
                $errorMessage = "Terjadi kesalahan saat menyimpan data: " . $stmt->error;
            }

            $stmt->close();
        } else {
            $errorMessage = "Gagal mempersiapkan query: " . $koneksi->error;
        }
    }
}

// Tutup koneksi setelah selesai
$koneksi->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Halaman Kontak & Ulasan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 30px auto;
        }
        label {
            display: block;
            margin-top: 15px;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
        }
        button {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        p.success { color: green; }
        p.error { color: red; }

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
        nav ul li a:hover { color: #ffc107; }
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

<h2>Kontak & Ulasan</h2>

<?php if ($successMessage): ?>
    <p class="success"><?= htmlspecialchars($successMessage) ?></p>
<?php elseif ($errorMessage): ?>
    <p class="error"><?= htmlspecialchars($errorMessage) ?></p>
<?php endif; ?>

<form method="POST" action="">
    <label for="nama">Nama:</label>
    <input type="text" id="nama" name="nama" required>

    <label for="gmail">Email (Gmail):</label>
    <input type="email" id="gmail" name="gmail" required>

     <label for="gmail">password:</label>
    <input type="password" id="password" name="Password" required>


    <label for="ulasan">Ulasan:</label>
    <textarea id="ulasan" name="ulasan" rows="5" required></textarea>

    <button type="submit">Kirim Ulasan</button>
</form>

</body>
</html>
