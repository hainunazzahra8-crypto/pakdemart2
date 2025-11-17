<?php
$host="localhost";
$username="root";
$pass="";
$db="pakdemart2";

$koneksi =new mysqli($host,$username,$pass,$db);
if ($koneksi ->connect_error){
    die("koneksi anda gagal" .$koneksi ->connect_error);
}
?>