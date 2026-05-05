<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$hal = $_GET['hal'] ?? 'home';
?>

<div class="col-12">
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">

            <a class="navbar-brand" href="index.php?hal=main">Webku</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <!-- MENU KIRI -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                    <li class="nav-item">
                        <a class="nav-link <?= ($hal == 'home') ? 'active' : '' ?>" href="index.php?hal=home">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($hal == 'about') ? 'active' : '' ?>" href="index.php?hal=about">About Me</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($hal == 'contact') ? 'active' : '' ?>" href="index.php?hal=contact">Contact Me</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            My Studies
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="index.php?hal=jenis_list">Level</a></li>
                            <li><a class="dropdown-item" href="index.php?hal=produk_list">Studies</a></li>
                        </ul>
                    </li>

                </ul>

                <!-- MENU KANAN (LOGIN / USER) -->
                <ul class="navbar-nav ms-auto">

                    <?php if (!isset($_SESSION['username'])): ?>

                        <!-- BELUM LOGIN -->
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>

                    <?php else: ?>

                        <!-- SUDAH LOGIN -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                <?= $_SESSION['username'] ?> (<?= $_SESSION['role'] ?>)
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="logout.php">Logout</a>
                                </li>
                            </ul>
                        </li>

                    <?php endif; ?>

                </ul>

            </div>
        </div>
    </nav>
</div>