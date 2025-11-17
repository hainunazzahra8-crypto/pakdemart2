<?php
include 'koneksiuser.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['Email'] ?? '';
    $password = $_POST['Password'] ?? '';

    // Contoh validasi login sederhana
    if ($email == "AdminGacor@Gmail.com" && $password == "Gacor69") {
        $_SESSION['Email'] = $email;
        header("Location: utama.php");
        exit();
    } else {
        $error = "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>

<h2> PAKDE MART </H2>

<?php if (isset($error)): ?>
    <p style="color:red; font-weight:bold;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<div class="wrapper">
<form action="" method="POST" autocomplete="off" novalidate>

    <!-- Dummy input agar browser tidak autofill -->
    <input type="text" name="fakeusernameremembered" style="display:none" autocomplete="off" />
    <input type="password" name="fakepasswordremembered" style="display:none" autocomplete="off" />

    <div class="input-box">
        <span class="icon"><ion-icon name="mail"></ion-icon></span>
        <input type="email" name="Email" autocomplete="new-email" required />
        <label>Email</label>
    </div>
    <div class="input-box">
        <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
        <input type="password" name="Password" autocomplete="new-password" required />
        <label>Password</label>
    </div>
    <button type="submit" class="btn">Login</button>
</form>
</div>

<script src="script.js"></script>
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>
