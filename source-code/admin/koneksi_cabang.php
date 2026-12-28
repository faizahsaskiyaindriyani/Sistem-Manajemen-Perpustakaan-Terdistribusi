<?php
// FILE INI KHUSUS KONEKSI DATABASE CABANG

if(!isset($_SESSION['id_cabang'])){
    die("ID cabang tidak ditemukan");
}

$cabang = $_SESSION['id_cabang'];

if($cabang == '10120251'){
    require_once "../config/db_cabang_a.php";
}
elseif($cabang == '10120252'){
    require_once "../config/db_cabang_b.php";
}
elseif($cabang == '10120253'){
    require_once "../config/db_cabang_c.php";
}
else{
    die("Cabang tidak valid");
}

