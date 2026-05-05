<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id = $_GET['id'] ?? null;
$obj = new Jenis();

// FIX DI SINI
$row = !empty($id) ? $obj->getById($id) : [];

function val($r, $k)
{
    return isset($r[$k]) ? htmlspecialchars($r[$k]) : '';
}
?>

<style>
    .form-container {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .form-label {
        font-size: 14px;
        color: #374151;
    }

    .form-control {
        border-radius: 8px;
    }

    .btn-custom {
        background: #4f46e5;
        color: #fff;
        border-radius: 8px;
    }
</style>

<div class="container mt-3">
    <div class="form-container">

        <h4><?= $id ? 'Edit Level' : 'Tambah Level' ?></h4>

        <form method="POST" action="controller/jenisController.php">

            <div class="mb-3">
                <label class="form-label">Nama Level</label>
                <input type="text" name="nama" class="form-control"
                    value="<?= val($row, 'nama') ?>" required>
            </div>

            <?php if (!$id): ?>
                <button class="btn btn-custom" name="proses" value="simpan">Simpan</button>
            <?php else: ?>
                <button class="btn btn-custom" name="proses" value="ubah">Update</button>
                <input type="hidden" name="idx" value="<?= $id ?>">
            <?php endif; ?>

            <a href="index.php?hal=jenis_list" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>