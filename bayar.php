<?php
session_start();
include 'koneksiuser.php'; 

$show_struk = false;


// --- Normalisasi saat ambil dari GET id ---
if (isset($_GET['id'])) {
    $id_produk = (int)$_GET['id'];

    $query_produk = "SELECT * FROM keranjang WHERE id = ?";
    $stmt_produk = mysqli_prepare($koneksi, $query_produk);
    mysqli_stmt_bind_param($stmt_produk, 'i', $id_produk);
    mysqli_stmt_execute($stmt_produk);
    $result_produk = mysqli_stmt_get_result($stmt_produk);
    $produk_row = mysqli_fetch_assoc($result_produk);

  if ($produk_row) {
    // Kalau belum ada pesanan di session, buat array kosong
    if (!isset($_SESSION['pesanan'])) {
        $_SESSION['pesanan'] = [];
    }

    $nama_produk = $produk_row['Nama_produk'] ?? 'Produk';
    $harga       = (int)($produk_row['Harga_Satuan'] ?? 0);
    $gambar      = $produk_row['gambar'] ?? 'default.png';
    $jumlah_baru = (int)($produk_row['jumlah'] ?? 1);

    // Cek apakah produk ini sudah ada di keranjang
    $found = false;
    foreach ($_SESSION['pesanan'] as &$p) {
        if ($p['Nama_produk'] === $nama_produk) {
            $p['jumlah'] += $jumlah_baru; // tambahkan jumlah
            $found = true;
            break;
        }
    }

    // kalau belum ada, tambahkan produk baru
    if (!$found) {
        $_SESSION['pesanan'][] = [
            'Nama_produk'   => $nama_produk,
            'Harga_Satuan'  => $harga,
            'jumlah'        => $jumlah_baru,
            'Gambar'        => $gambar
        ];
    }
}


    mysqli_stmt_close($stmt_produk);
}

// --- Jika ada form yang mengirim 'produk' (mis. update jumlah dari form) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['produk'])) {
    // Pastikan struktur benar — jika form mengirim JSON, decode terlebih dahulu
    $posted = $_POST['produk'];

    // Jika product dikirim sebagai JSON string dari JS, decode:
    if (is_string($posted)) {
        $decoded = json_decode($posted, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            $posted = $decoded;
        }
    }

    // Normalisasi array produk sebelum simpan ke session
    $clean = [];
    if (is_array($posted)) {
        foreach ($posted as $item) {
            // jika item adalah associative array
            $clean[] = [
                'Nama_produk'  => isset($item['Nama_produk']) ? (string)$item['Nama_produk'] : (isset($item['nama']) ? (string)$item['nama'] : 'Produk'),
                'Harga_Satuan' => isset($item['Harga_Satuan']) ? (int)$item['Harga_Satuan'] : (isset($item['harga']) ? (int)$item['harga'] : 0),
                'jumlah'       => isset($item['jumlah']) ? (int)$item['jumlah'] : (isset($item['qty']) ? (int)$item['qty'] : 1),
                'Gambar'       => !empty($item['Gambar']) ? $item['Gambar'] : (!empty($item['gambar']) ? $item['gambar'] : 'default.png')
            ];
        }
    }

    $_SESSION['pesanan'] = $clean;
}

// --- Proses pembayaran: simpan ke session pembayaran & database ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['metode'])) {

    // pastikan ada pesanan
    $produk_data = $_SESSION['pesanan'] ?? [];

    // validasi input pembayaran singkat
    $nama_penerima = trim($_POST['nama_penerima'] ?? '');
    $no_rekening   = trim($_POST['no_rekening'] ?? '');
    $alamat        = trim($_POST['alamat'] ?? '');
    $metode        = trim($_POST['metode'] ?? '');
    $tanggal       = trim($_POST['tanggal'] ?? date('Y-m-d H:i:s'));

    $_SESSION['pembayaran'] = [
        'produk'        => $produk_data,
        'nama_penerima' => $nama_penerima,
        'no_rekening'   => $no_rekening,
        'alamat'        => $alamat,
        'metode'        => $metode,
        'tanggal'       => $tanggal
    ];

    // Jika tidak ada produk, jangan lanjut simpan DB
    if (!is_array($produk_data) || count($produk_data) === 0) {
        $show_struk = true; // tetap tampilkan struk (kosong) atau handle error sesuai kebutuhan
    } else {
        $id_user = $_SESSION['id_user'] ?? 1; // pastikan login menyimpan ini

        $query_insert = "INSERT INTO pesanan 
            (id_user, Nama_produk, jumlah, Harga_Satuan, total_harga, tanggal, status, alamat, metode, nama_penerima, no_rekening)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt_insert = mysqli_prepare($koneksi, $query_insert);
        if (!$stmt_insert) {
            // debugging: tampilkan error prepare
            die("Prepare failed: " . mysqli_error($koneksi));
        }

        foreach ($produk_data as $p) {
            // akses aman dengan fallback
            $nama_produk   = $p['Nama_produk'] ?? ($p['nama'] ?? 'Produk');
            $harga_satuan  = (int)($p['Harga_Satuan'] ?? ($p['harga'] ?? 0));
            $jumlah        = (int)($p['jumlah'] ?? ($p['qty'] ?? 1));
            $total_harga   = $harga_satuan * $jumlah;
            $status        = 'pending';

            // bind and execute untuk tiap item
            mysqli_stmt_bind_param(
                $stmt_insert,
                'isiiissssss',
                $id_user,
                $nama_produk,
                $jumlah,
                $harga_satuan,
                $total_harga,
                $tanggal,
                $status,
                $alamat,
                $metode,
                $nama_penerima,
                $no_rekening
            );

            if (!mysqli_stmt_execute($stmt_insert)) {
                // jika gagal, debug error
                error_log("Insert error: " . mysqli_stmt_error($stmt_insert));
                // pilihan: continue atau die(); aku sarankan log dan continue
            }
        }

        mysqli_stmt_close($stmt_insert);
        $show_struk = true;
    }
}


$produk = $_SESSION['pesanan'] ?? [];

?>



<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Bayar Pesanan</title>
    <style>
      
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            color: #333;
            overflow-x: hidden;
            position: relative;
        }

        /* Efek partikel latar belakang */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="1" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
            animation: float 20s infinite linear;
            z-index: -1;
        }

        @keyframes float {
            0% { transform: translateY(0); }
            100% { transform: translateY(-100px); }
        }

        .container {
            display: flex;
            justify-content: space-around;
            align-items: flex-start;
            padding: 40px;
            gap: 40px;
            max-width: 1400px;
            margin: 0 auto;
            flex-wrap: wrap;
        }

        .card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 30px;
            width: 45%;
            min-width: 400px;
            animation: slideIn 1s ease-out;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            animation: shimmer 4s infinite;
            z-index: -1;
        }

        @keyframes slideIn {
            0% { transform: translateY(-50px); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }

        @keyframes shimmer {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .card h2 {
            color: #fff;
            border-bottom: 3px solid rgba(255, 255, 255, 0.3);
            padding-bottom: 15px;
            margin-bottom: 25px;
            font-size: 28px;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
            animation: glow 2s ease-in-out infinite alternate;
        }

        @keyframes glow {
            0% { text-shadow: 0 2px 4px rgba(0,0,0,0.3); }
            100% { text-shadow: 0 2px 10px rgba(255,255,255,0.5); }
        }

        .produk-item {
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding: 15px 0;
            gap: 20px;
            transition: all 0.3s ease;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .produk-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .produk-item img {
            width: 90px;
            height: 90px;
            border-radius: 15px;
            object-fit: cover;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .produk-item:hover img {
            transform: scale(1.1);
        }

        .produk-item h3 {
            margin: 0;
            font-size: 20px;
            color: #fff;
            font-weight: 600;
        }

        .produk-item p {
            margin: 5px 0;
            color: rgba(255, 255, 255, 0.8);
            font-size: 16px;
        }

        .total {
            text-align: right;
            margin-top: 20px;
            font-size: 22px;
            font-weight: bold;
            color: #fff;
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        label {
            font-weight: 600;
            display: block;
            margin-top: 15px;
            color: #000;
            font-size: 16px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            font-size: 16px;
            border: none;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.9);
            color: #000;
            transition: all 0.3s ease;
            outline: none;
        }

        input::placeholder, select {
            color: #666;
        }

        input:focus, select:focus {
            background: rgba(255, 255, 255, 1);
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.5);
            transform: scale(1.02);
        }

        .btn {
            background: linear-gradient(45deg, #ff6b6b, #feca57);
            border: none;
            color: white;
            border-radius: 15px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 20px;
            padding: 15px;
            font-size: 18px;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.3);
        }

        .no-data {
            text-align: center;
            font-weight: bold;
            color: rgba(255, 255, 255, 0.8);
            font-size: 18px;
            background: rgba(255, 255, 255, 0.1);
            padding: 30px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
        }

        /* Styling khusus struk */
        .struk {
            background: rgba(255, 255, 255, 1);
            border: 2px solid rgba(40, 167, 69, 0.5);
            animation: successPulse 2s infinite;
        }

        .struk h2 {
            color: #28a745;
            text-shadow: none;
        }

        .struk .produk-item {
            border-bottom: 1px solid rgba(40, 167, 69, 0.3);
        }

        .struk .produk-item h3, .struk .produk-item p {
            color: #333;
        }

        .struk .total {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
        }

        .struk p {
            color: #333;
            font-weight: 600;
            margin: 10px 0;
        }

        @keyframes successPulse {
            0%, 100% { box-shadow: 0 15px 35px rgba(40, 167, 69, 0.2); }
            50% { box-shadow: 0 15px 35px rgba(40, 167, 69, 0.4); }
        }

        /* Responsivitas */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                padding: 20px;
                gap: 20px;
            }
            .card {
                width: 100%;
                min-width: unset;
                padding: 20px;
            }
            .produk-item {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            .produk-item img {
                width: 100px;
                height: 100px;
            }
        }

        .btn-home {
    display: inline-block;
    background: #0b1d3a;
    color: #fff;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    margin-top: 100px;
    transition: 0.3s;

}
.btn-home:hover {
    background: #162b56;
}
    </style>
</head>
<body>

<div class="container">
    <?php if ($show_struk): ?>
        <!-- Tampilkan struk pembayaran -->
        <div class="card struk">
            <h2>Struk Pembayaran</h2>
            <?php 
                $data = $_SESSION['pembayaran']; 
                $total = 0;
            ?>
            <?php foreach ($data['produk'] as $p): 
                $subtotal = $p['Harga_Satuan'] * $p['jumlah'];
                $total += $subtotal;
            ?>
                <div class="produk-item">
                  
                    <div>
                        <h3><?= htmlspecialchars($p['Nama_produk']) ?></h3>
                        <p>Harga Satuan: Rp <?= number_format($p['Harga_Satuan'], 0, ',', '.') ?></p>
                        <p>Jumlah: <?= htmlspecialchars($p['jumlah']) ?></p>
                        <p><strong>Subtotal: Rp <?= number_format($subtotal, 0, ',', '.') ?></strong></p>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="total">Total Bayar: Rp <?= number_format($total, 0, ',', '.') ?></div>
            <hr style="border: 1px solid rgba(40, 167, 69, 0.3); margin: 20px 0;">
            <p><strong>Nama Penerima:</strong> <?= htmlspecialchars($data['nama_penerima']) ?></p>
            <p><strong>Alamat:</strong> <?= htmlspecialchars($data['alamat']) ?></p>
            <p><strong>Metode Pembayaran:</strong> <?= htmlspecialchars($data['metode']) ?></p>
            <p><strong>No. Rekening / E-Wallet:</strong> <?= htmlspecialchars($data['no_rekening']) ?></p>
            <p><strong>Tanggal:</strong> <?= htmlspecialchars($data['tanggal']) ?></p>

          

        </div>
<div class= "btn-home">
          <a href="home.php" class="btn-home">🏠 Kembali ke Beranda</a>

            </div>
        <?php 
            
            unset($_SESSION['pembayaran']);
        ?>
    <?php else: ?>
       
        <div class="card">
            <h2>daftar pesanan</h2>
            <?php if (!empty($produk)): ?>
                <?php 
                    $total = 0;
                    foreach ($produk as $p):
                        $subtotal = $p['Harga_Satuan'] * $p['jumlah'];
                        $total += $subtotal;
                ?>
                    <div class="produk-item">
                          <img src="../login/uploads/<?= htmlspecialchars($p['Gambar'] ?? 'default.png') ?>" alt="<?= htmlspecialchars($p['Nama_produk']) ?>">
                        <div>
                            <h3><?= htmlspecialchars($p['Nama_produk']) ?></h3>
                            <p>Harga Satuan: Rp <?= number_format($p['Harga_Satuan'], 0, ',', '.') ?></p>
                            <p>Jumlah: <?= htmlspecialchars($p['jumlah']) ?></p>
                            <p><strong>Subtotal: Rp <?= number_format($subtotal, 0, ',', '.') ?></strong></p>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="total">Total Bayar: Rp <?= number_format($total, 0, ',', '.') ?></div>
         
            <?php endif; ?>
        </div>

        <div class="card">
            <h2>Metode Pembayaran</h2>
            <?php if (!empty($produk)): ?>
            <form action="" method="POST">
                <label for="metode">Pilih Metode:</label>
                <select name="metode" id="metode" required>
                    <option value="">-- Pilih --</option>
                    <option value="Transfer Bank">Transfer Bank</option>
                    <option value="E-Wallet">E-Wallet (Dana, OVO, dll)</option>
                </select>

                <label>Nama Penerima:</label>
                <input type="text" name="nama_penerima" required>

                <label>No. Rekening / E-Wallet:</label>
                <input type="text" name="no_rekening" required>

                <label>Alamat:</label>
                <input type="text" name="alamat" required>

                <label>Tanggal:</label>
                <input type="text" name="tanggal" value="<?= date('Y-m-d H:i:s') ?>" readonly>

                <button type="submit" class="btn">Bayar Sekarang</button>
            </form>
           
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
