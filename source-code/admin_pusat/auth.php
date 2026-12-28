<?php
session_start();
if(!isset($_SESSION['super_admin'])){
    header("Location: /perpustakaan/login/login.php");
    exit;
}
