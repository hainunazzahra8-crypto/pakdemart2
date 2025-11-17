<?php

include "koneksiuser.php";
$query = "SELECT * FROM login";
$result = mysqli_query($koneksi,$query);
if(!$result){
    die("Maaf, Query kamu Gagal:".mysqli_error($koneksi));
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <div class="form-box register">
            <h2>Registrasion</h2>
            <form action="proses_register.php" method="POST">
    <div class="input-box">
        <span class="icon"><ion-icon name="person"></ion-icon></span>
        <input type="text" name="Username" required>
        <label>Username</label>
    </div>

    <div class="input-box">
        <span class="icon"><ion-icon name="mail"></ion-icon></span>
        <input type="email" name="Email" required>
        <label>Email</label>
    </div>

    <div class="input-box">
        <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
        <input type="password" name="Password" required>
        <label>Password</label>
    </div>

    <div class="remember-forgot">
        <label><input type="checkbox" name="terms" required> Agree to the terms & conditions</label>
    </div>

    <button type="submit" class="btn">Register</button>

    <div class="login-register">
        <p>Already have an account?<a href="login.php" class="login-link">Login</a></p>
    </div>
</form>

        </div>
    </div>
</body>
</html>