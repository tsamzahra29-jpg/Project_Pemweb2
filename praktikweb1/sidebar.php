<?php
session_start();

// halaman aktif
$hal = $_GET['hal'] ?? 'home';

// ambil foto dari session (default admin.jpeg)
$foto = $_SESSION['foto'] ?? 'admin.jpeg';

// set path foto
$path_foto = 'images/' . $foto;

// cek apakah file ada
if (!file_exists($path_foto) || empty($foto)) {
    $path_foto = 'images/admin.jpeg';
}
?>

<!-- PROFILE -->
<div class="list-group mb-3">
  <div class="list-group-item active text-center">
    👤 Profile
  </div>

  <div class="list-group-item text-center">
    <img src="<?= $path_foto ?>" width="70" height="70"
         class="rounded-circle mb-2"
         style="object-fit:cover;">

    <h6 class="mb-0">
      <?= isset($_SESSION['user']) ? ucfirst($_SESSION['user']) : 'Guest' ?>
    </h6>

    <small class="text-muted">
      <?= isset($_SESSION['role']) ? ucfirst($_SESSION['role']) : 'Not Login' ?>
    </small>
  </div>
</div>

<!-- MENU -->
<div class="list-group mb-3">
  <div class="list-group-item active text-center">📚 Menu</div>

  <a href="index.php?hal=home"
     class="list-group-item list-group-item-action <?= ($hal=='home')?'active':'' ?>">
     🏠 Home
  </a>

  <a href="index.php?hal=jenis_list"
     class="list-group-item list-group-item-action <?= ($hal=='jenis_list')?'active':'' ?>">
     🎓 Level
  </a>

  <a href="index.php?hal=produk_list"
     class="list-group-item list-group-item-action <?= ($hal=='produk_list')?'active':'' ?>">
     📖 Studies
  </a>
</div>

<!-- INFO -->
<div class="list-group mb-3">
  <div class="list-group-item active text-center">ℹ️ Info</div>

  <div class="list-group-item">✔ Kelola Jenjang Pendidikan</div>
  <div class="list-group-item">✔ Kelola Riwayat Studi</div>
  <div class="list-group-item">✔ Sistem Login User</div>
</div>