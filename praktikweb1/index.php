<?php
// WAJIB PALING ATAS (tidak boleh ada spasi sebelum ini)
session_start();

// koneksi & model
include_once 'koneksi.php';
include_once 'models/Jenis.php';
include_once 'models/Produk.php';

// DEFAULT HALAMAN = main (dashboard)
$hal = $_GET['hal'] ?? 'main';

// HALAMAN YANG BUTUH LOGIN (TIDAK TERMASUK MAIN)
$private_pages = [
    'jenis_list',
    'produk_list',
    'jenis_form',
    'produk_form',
    'produk_detail',
    'jenis_detail'
];

// PROTEKSI LOGIN
if (in_array($hal, $private_pages) && !isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Praktik Web</title>

    <link rel="stylesheet" href="./bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f5f5f5;
        }

        .card {
            border-radius: 12px;
        }

        .list-group {
            border-radius: 12px;
            overflow: hidden;
            position: sticky;
            top: 20px;
        }
    </style>
</head>

<body>

    <div class="container mt-3">

        <!-- HEADER -->
        <div class="row">
            <?php include_once "header.php" ?>
        </div>

        <!-- MENU -->
        <div class="row mb-3">
            <?php include_once "menu.php" ?>
        </div>

        <!-- MAIN + SIDEBAR -->
        <div class="row">

            <!-- SIDEBAR -->
            <div class="col-md-3">
                <?php include_once "sidebar.php" ?>
            </div>

            <!-- MAIN CONTENT -->
            <div class="col-md-9">
                <?php
                if (file_exists($hal . '.php')) {
                    include_once $hal . '.php';
                } else {
                    echo "<div class='alert alert-danger'>Halaman tidak ditemukan!</div>";
                }
                ?>
            </div>

        </div>

        <!-- FOOTER -->
        <div class="row mt-4">
            <?php include_once "footer.php" ?>
        </div>

    </div>

    <script src="./bootstrap.bundle.min.js"></script>
</body>

</html>