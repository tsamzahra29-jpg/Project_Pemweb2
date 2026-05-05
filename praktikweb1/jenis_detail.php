<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id = $_GET['id'] ?? null;
$obj = new Jenis();

// FIX DI SINI
$row = !empty($id) ? $obj->getById($id) : null;
?>

<style>
    .detail-container {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .table-custom th {
        width: 30%;
        background: #f9fafb;
    }
</style>

<div class="container mt-3">
    <div class="detail-container">

        <h4>Detail Level</h4>

        <?php if ($row): ?>
            <table class="table table-bordered">
                <tr>
                    <th>ID</th>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                </tr>
                <tr>
                    <th>Nama</th>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                </tr>
            </table>
        <?php else: ?>
            <div class="alert alert-warning">Data tidak ditemukan</div>
        <?php endif; ?>

        <a href="index.php?hal=jenis_list" class="btn btn-primary">Kembali</a>

    </div>
</div>