<?php
session_start();
include "koneksiuser.php";

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['Nama']);
    $email = trim($_POST['Gmail']);
    $password = $_POST['Password'];

    // Validasi input
    if (empty($nama) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($password)) {
        $error = "Semua field harus diisi dengan benar!";
    } else {
        // Cek apakah email sudah terdaftar
        $cek_stmt = mysqli_prepare($koneksi, "SELECT * FROM user WHERE Gmail = ?");
        mysqli_stmt_bind_param($cek_stmt, 's', $email);
        mysqli_stmt_execute($cek_stmt);
        $result = mysqli_stmt_get_result($cek_stmt);

        if (mysqli_num_rows($result) > 0) {
            $error = "Email sudah terdaftar. Gunakan email lain.";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Ambil ID terakhir
            $result2 = mysqli_query($koneksi, "SELECT MAX(id_user) AS max_id FROM user");
            $row = mysqli_fetch_assoc($result2);
            $last_id = $row['max_id'] ?? 0;
            $new_id = $last_id + 1;

            // Insert user baru
            $stmt = mysqli_prepare($koneksi, "INSERT INTO user (id_user, Nama, Gmail, password) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "isss", $new_id, $nama, $email, $hashed_password);

            if (mysqli_stmt_execute($stmt)) {
                // Set session setelah signup berhasil (agar langsung masuk home tanpa login ulang)
                $_SESSION['id_user'] = $new_id;
                $_SESSION['nama_user'] = $nama;
                $_SESSION['mail'] = $email;
                header("Location: home.php");
                exit();
            } else {
                $error = "Terjadi kesalahan saat mendaftar: " . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        }
        mysqli_stmt_close($cek_stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up User</title>
    <style>
        /* Reset dan font dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); /* Gradien biru-ungu keren */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
            overflow-x: hidden;
        }

        /* Container form */
        .signup-container {
            background: rgba(255, 255, 255, 0.95); /* Semi-transparan untuk efek glass */
            padding: 40px;
            border-radius: 20px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px); /* Efek blur untuk tampilan modern */
            animation: fadeIn 0.8s ease-in-out; /* Animasi masuk halus */
        }

        /* Animasi fade in */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Judul */
        h2 {
            text-align: center;
            color: #4a4a4a;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: 600;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Error message */
        .error {
            color: #e74c3c;
            text-align: center;
            font-size: 14px;
            margin-bottom: 20px;
            background: #ffeaea;
            padding: 10px;
            border-radius: 8px;
            border-left: 4px solid #e74c3c;
        }

        /* Form elements */
        form {
            display: flex;
            flex-direction: column;
        }

        input {
            width: 100%;
            padding: 15px;
            margin: 10px 0;
            border: 2px solid #ddd;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f9f9f9;
        }

        input:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 10px rgba(102, 126, 234, 0.3);
            background: #fff;
        }

        /* Button */
        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 18px;
            font-weight: 600;
            margin-top: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }

        button:active {
            transform: translateY(0);
        }

        /* Link ke login */
        p {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }

        a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        /* Responsivitas */
        @media (max-width: 480px) {
            .signup-container {
                padding: 30px 20px;
                margin: 20px;
            }
            h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <h2>Sign Up</h2>
        <?php if (!empty($error)): ?>
            <p class="error"><?= htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="Nama" placeholder="Nama Lengkap" required>
            <input type="email" name="Gmail" placeholder="Gmail" required>
            <input type="password" name="Password" placeholder="Password" required>
            <button type="submit">Daftar</button>
        </form>
        <p>Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
</body>
</html>
