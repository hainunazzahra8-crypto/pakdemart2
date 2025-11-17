<?php
session_start(); 
include 'koneksiuser.php'; 

// Tambah pesanan ke session
if (isset($_POST['Nama_produk'])) {
    $key = $_POST['Nama_produk']; 
    if (isset($_SESSION['pesanan'][$key])) {
        $_SESSION['pesanan'][$key]['jumlah'] += 1;
    } else {
        $_SESSION['pesanan'][$key] = [
            'harga' => $_POST['Harga_Satuan'],
            'gambar' => $_POST['Gambar'],
            'jumlah' => 1
        ];
    }
}

// Hapus pesanan
if (isset($_GET['hapus'])) {
    $key = $_GET['hapus'];
    unset($_SESSION['pesanan'][$key]);
}

$pesanan = $_SESSION['pesanan'] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Pesanan</title>
<style>
body {
    font-family: "Poppins", sans-serif;
    background: url("https://www.fastpay.co.id/blog/wp-content/uploads/2019/10/24.-6-Tips-Menata-Warung-Sembako-Kecil-Agar-Lebih-Menarik-Pembeli.jpg") 
    no-repeat center center/cover;
    margin: 0;
}
.navbar {
    background: #007bff; color: white; padding: 15px 20px;
    display: flex; align-items: center; justify-content: space-between;
}
.navbar a { color: white; text-decoration: none; font-weight: bold; }
.produk-list { display: flex; flex-direction: column; gap: 20px; margin: 20px; }
.pesanan-card {
    position: relative; display: flex; align-items: center;
    background: white; padding: 15px; border-radius: 15px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
.pesanan-card img { width: 90px; border-radius: 10px; margin-right: 15px; }
.hapus-btn {
    position: absolute; top: 10px; right: 10px;
    background: #dc3545; border: none; color: white;
    border-radius: 50%; width: 25px; height: 25px; font-size: 16px; cursor: pointer;
}
.info h3 { margin: 0; font-size: 18px; }
.jumlah { margin-top: 5px; }
.jumlah button {
    padding: 5px 10px; border: none; border-radius: 5px;
    background: #007bff; color: white; cursor: pointer; font-weight: bold;
}
.jumlah input {
    width: 40px; text-align: center; border: 1px solid #ccc;
    border-radius: 5px; margin: 0 5px;
}
.action-btns {
    display: flex; justify-content: center; gap: 10px; margin: 20px;
}
.btn {
    padding: 10px 20px; border-radius: 25px;
    border: none; cursor: pointer; color: white; font-weight: bold;
}
.tambah-lain { background: #dc3545; }
.bayar { background: #28a745; }
</style>
</head>
<body>

<nav class="navbar">
    <a href="home.php">← Kembali ke Menu</a>
    <h2>Detail Pesanan</h2>
</nav>

<section class="detail-container">
    <div class="produk-list">
        <?php if (empty($pesanan)): ?>
            <p style="text-align:center; font-weight:bold;">Belum ada pesanan.</p>
        <?php else: ?>
            <?php foreach ($pesanan as $nama => $item): 
                $idSafe = md5($nama); // bikin ID aman biar gak rusak
            ?>
                <div class="pesanan-card">
                    <form method="GET" style="position:absolute; top:10px; right:10px;">
                        <input type="hidden" name="hapus" value="<?= htmlspecialchars($nama) ?>">
                        <button type="submit" class="hapus-btn">×</button>
                    </form>
                    <img src="../login/uploads/<?= htmlspecialchars($item['gambar'] ?? 'default.png') ?>" alt="<?= htmlspecialchars($nama) ?>">
                    <div class="info">
                        <h3><?= htmlspecialchars($nama) ?></h3>
                        <p>Harga satuan: Rp <?= number_format((float)($item['harga'] ?? 0), 0, ',', '.') ?></p>
                        <div class="jumlah">
                            <button type="button" onclick="ubahJumlah('<?= $idSafe ?>', -1)">-</button>
                            <input type="text" id="qty<?= $idSafe ?>" value="<?= $item['jumlah'] ?>" readonly>
                            <button type="button" onclick="ubahJumlah('<?= $idSafe ?>', 1)">+</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="action-btns">
        <a href="home.php?from=detail" class="btn tambah-lain">+ Tambah Pesanan Lain</a>

        <?php if (!empty($pesanan)): ?>
        <form id="formBayar" action="bayar.php" method="POST">
            <?php $i = 0; foreach ($pesanan as $nama => $item): 
                $idSafe = md5($nama); 
            ?>
                <input type="hidden" name="produk[<?= $i ?>][Nama_produk]" value="<?= htmlspecialchars($nama) ?>">
                <input type="hidden" name="produk[<?= $i ?>][Harga_Satuan]" value="<?= htmlspecialchars($item['harga'] ?? '') ?>">
                <input type="hidden" name="produk[<?= $i ?>][Gambar]" value="<?= htmlspecialchars($item['gambar'] ?? '') ?>">
                <input type="hidden" class="jumlah-hidden" data-id="<?= $idSafe ?>" name="produk[<?= $i ?>][jumlah]" value="<?= $item['jumlah'] ?>">
            <?php $i++; endforeach; ?>
            <button type="submit" class="btn bayar">Bayar Pesanan</button>
        </form>
        <?php endif; ?>
    </div>
</section>

<script>
// Fungsi ubah jumlah dan sinkronisasi dengan input hidden
function ubahJumlah(idSafe, delta) {
    const qtyField = document.getElementById('qty' + idSafe);
    const hiddenField = document.querySelector(`.jumlah-hidden[data-id='${idSafe}']`);

    if (!qtyField || !hiddenField) return;

    let qty = parseInt(qtyField.value) + delta;
    if (qty < 1) qty = 1;

    qtyField.value = qty;
    hiddenField.value = qty;
}
</script>

</body>
</html>
