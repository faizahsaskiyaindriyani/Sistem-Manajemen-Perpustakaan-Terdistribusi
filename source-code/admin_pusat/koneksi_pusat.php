<?php
session_start();
$conn = mysqli_connect("localhost","root","","db_perpus_pusat");

if(!$conn){
    die("Koneksi gagal");
}
?>
