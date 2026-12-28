<?php
session_start();

/* CEK KHUSUS ADMIN CABANG */
if(!isset($_SESSION['admin'])){
    header("Location: /perpustakaan/login/login.php");
    exit;
}
