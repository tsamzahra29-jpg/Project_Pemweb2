<?php
// ❌ JANGAN ADA session_start() DI SINI
// ❌ JANGAN ADA header() DI SINI

require_once 'models/Jenis.php';

$obj_jenis = new Jenis();
$rs = $obj_jenis->index();
?>

<div class="card shadow-sm mt-3">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">🎓 Data Level (Jenis)</h4>
            <a href="index.php?hal=jenis_form" class="btn btn-primary">
                + Tambah Level
            </a>
        </div>

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Level</th>
                    <th width="25%">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($rs)): ?>
                    <?php $no = 1;
                    foreach ($rs as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td>

                                <!-- EDIT -->
                                <a href="index.php?hal=jenis_form&id=<?= $row['id'] ?>"
                                    class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <!-- HAPUS -->
                                <form method="POST" action="controller/jenisController.php"
                                    style="display:inline;">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">

                                    <button type="submit"
                                        name="proses" value="hapus"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus data ini?')">
                                        Hapus
                                    </button>
                                </form>

                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            Data belum tersedia
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>
</div>