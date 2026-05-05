<?php
require_once '../koneksi.php';   // 🔥 INI YANG KURANG
require_once '../models/Jenis.php';

$obj = new Jenis();

$proses = $_POST['proses'] ?? '';

switch ($proses) {

    case 'simpan':
        $data = [$_POST['nama']];
        $obj->simpan($data);
        break;

    case 'ubah':
        $data = [$_POST['nama'], $_POST['idx']];
        $obj->simpan($data);
        break;

    case 'hapus':
        $obj->delete($_POST['id']);
        break;
}

header("Location: ../index.php?hal=jenis_list");
exit;
