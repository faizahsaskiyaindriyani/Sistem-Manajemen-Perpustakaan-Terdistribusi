<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/style.css">

    <!-- Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-info">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="dashboard.php">
            <img src="../assets/img/logo1.png" 
                alt="Logo" 
                height="80"
                class="rounded-circle">
                Perpustakaan Merdeka
        </a>
        

        <div class="d-flex align-items-center gap-3 text-white">
            <?php if(isset($_SESSION['admin']) && isset($_SESSION['id_cabang'])): ?>
                <span>Cabang | <?= $_SESSION['id_cabang'] ?></span>
            <?php elseif(isset($_SESSION['super_admin'])): ?>
                <span>Pusat | <?= $_SESSION['super_admin'] ?></span>
            <?php else: ?>
                <span>Guest</span>
            <?php endif; ?>


            <div class="dropdown">
                <button class="btn btn-outline-light btn-sm dropdown-toggle d-flex align-items-center gap-1"
                        type="button"
                        id="dropdownMenuButton"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    <i class="fa-solid fa-gear"></i>
                    <span>Menu</span>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                        <button class="dropdown-item d-flex align-items-center gap-2" onclick="toggleDark()">
                            <i class="fa-solid fa-moon text-secondary"></i>
                            Dark Mode
                        </button>
                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 text-danger"
                        href="../login/logout.php"
                        onclick="return confirm('Yakin ingin logout?')">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            Logout
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</nav>

<div class="container mt-4 main-content">



<div class="container mt-4">
