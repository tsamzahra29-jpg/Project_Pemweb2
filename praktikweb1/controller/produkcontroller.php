<?php
include_once '../koneksi.php';
include_once '../models/Produk.php';

// tangkap data form (VERSI STUDIES)
$nama = $_POST['nama'];
$idlevel = $_POST['idlevel'];
$keterangan = $_POST['keterangan'];
$tahun_lulus = $_POST['tahun_lulus'];
$foto_sekolah = $_POST['foto_sekolah'];

$tombol = $_POST['proses'] ?? '';

// simpan ke array (HARUS 5 SESUAI MODEL)
$data = [
    $nama,
    $idlevel,
    $keterangan,
    $tahun_lulus,
    $foto_sekolah
];

$obj_produk = new Produk();

// proses tombol
switch ($tombol) {
    case 'simpan':
        $obj_produk->simpan($data);
        break;

    case 'ubah':
        $data[] = $_POST['idx']; // jadi 6 (sesuai query UPDATE)
        $obj_produk->ubah($data);
        break;

    case 'hapus':
        $obj_produk->hapus($_POST['id']);
        break;
}

// redirect
header('Location: ../index.php?hal=produk_list');
exit;