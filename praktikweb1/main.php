<?php
$isLogin = isset($_SESSION['username']);
?>

<div class="container mt-4">
    <h3 class="text-center mb-4">Main Menu</h3>

    <div class="row text-center">

        <!-- HOME -->
        <div class="col-md-4 mb-3">
            <a href="index.php?hal=home" class="text-decoration-none">
                <div class="card shadow p-4 hover-card">
                    <h5>🏠 Home</h5>
                </div>
            </a>
        </div>

        <!-- ABOUT -->
        <div class="col-md-4 mb-3">
            <a href="index.php?hal=about" class="text-decoration-none">
                <div class="card shadow p-4 hover-card">
                    <h5>👤 About Me</h5>
                </div>
            </a>
        </div>

        <!-- CONTACT -->
        <div class="col-md-4 mb-3">
            <a href="index.php?hal=contact" class="text-decoration-none">
                <div class="card shadow p-4 hover-card">
                    <h5>📞 Contact</h5>
                </div>
            </a>
        </div>

        <!-- LEVEL -->
        <div class="col-md-4 mb-3">
            <a href="index.php?hal=jenis_list" class="text-decoration-none">
                <div class="card shadow p-4 hover-card">
                    <h5>🎓 Level</h5>
                </div>
            </a>
        </div>

        <!-- STUDIES -->
        <div class="col-md-4 mb-3">
            <a href="index.php?hal=produk_list" class="text-decoration-none">
                <div class="card shadow p-4 hover-card">
                    <h5>📚 Studies</h5>
                </div>
            </a>
        </div>

        <!-- TAMBAH (HANYA JIKA LOGIN) -->
        <?php if ($isLogin): ?>

            <div class="col-md-4 mb-3">
                <a href="index.php?hal=produk_form" class="text-decoration-none">
                    <div class="card shadow p-4 hover-card">
                        <h5>➕ Tambah Studies</h5>
                    </div>
                </a>
            </div>

            <div class="col-md-4 mb-3">
                <a href="index.php?hal=jenis_form" class="text-decoration-none">
                    <div class="card shadow p-4 hover-card">
                        <h5>➕ Tambah Level</h5>
                    </div>
                </a>
            </div>

        <?php endif; ?>

        <!-- LOGIN / LOGOUT -->
        <div class="col-md-4 mb-3">
            <?php if ($isLogin): ?>
                <a href="logout.php" class="text-decoration-none">
                    <div class="card shadow p-4 hover-card bg-danger text-white">
                        <h5>🚪 Logout</h5>
                    </div>
                </a>
            <?php else: ?>
                <a href="login.php" class="text-decoration-none">
                    <div class="card shadow p-4 hover-card bg-primary text-white">
                        <h5>🔐 Login</h5>
                    </div>
                </a>
            <?php endif; ?>
        </div>

    </div>
</div>

<style>
    .hover-card {
        transition: 0.2s;
    }

    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
    }
</style>