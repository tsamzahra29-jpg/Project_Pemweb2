<?php
$obj_jenis = new Jenis(); // level
$rs = $obj_jenis->index();

// proses edit
$id = $_REQUEST['id'] ?? '';
$obj_produk = new Produk();

if(!empty($id)){
    $row = $obj_produk->getProduk($id);
} else {
    $row = [];
}
?>

<div class="container px-5 my-5">
<h3>Form Studies</h3>

<form method="POST" action="controller/produkcontroller.php">

<!-- NAMA -->
<div class="form-floating mb-3">
    <input class="form-control" name="nama"
        value="<?= $row['nama'] ?? '' ?>" type="text" placeholder="Nama Study" required />
    <label>Nama Study</label>
</div>

<!-- LEVEL -->
<div class="form-floating mb-3">
    <select class="form-select" name="idlevel" required>
        <option value="">-- Pilih Level --</option>
        <?php foreach($rs as $jenis){ 
            $sel = (isset($row['idlevel']) && $jenis['id'] == $row['idlevel']) ? "selected" : "";
        ?>
        <option value="<?= $jenis['id'] ?>" <?= $sel ?>>
            <?= $jenis['nama'] ?>
        </option>
        <?php } ?>
    </select>
    <label>Level Pendidikan</label>
</div>

<!-- KETERANGAN -->
<div class="form-floating mb-3">
    <textarea class="form-control" name="keterangan" style="height:100px"><?= $row['keterangan'] ?? '' ?></textarea>
    <label>Keterangan</label>
</div>

<!-- TAHUN LULUS -->
<div class="form-floating mb-3">
    <input class="form-control" name="tahun_lulus"
        value="<?= $row['tahun_lulus'] ?? '' ?>" type="number" placeholder="Tahun Lulus" required />
    <label>Tahun Lulus</label>
</div>

<!-- FOTO SEKOLAH -->
<div class="form-floating mb-3">
    <input class="form-control" name="foto_sekolah"
        value="<?= $row['foto_sekolah'] ?? '' ?>" type="text" placeholder="Foto Sekolah (nama file)" />
    <label>Foto Sekolah</label>
</div>

<!-- BUTTON -->
<div class="text-center">

<?php if(empty($id)){ ?>
    <button class="btn btn-primary" name="proses" type="submit" value="simpan">
        Simpan
    </button>
<?php } else { ?>
    <button class="btn btn-success" name="proses" type="submit" value="ubah">
        Ubah
    </button>
    <input type="hidden" name="idx" value="<?= $id ?>" />
<?php } ?>

<a href="index.php?hal=produk_list" class="btn btn-info">Kembali</a>

</div>
</form>
</div>