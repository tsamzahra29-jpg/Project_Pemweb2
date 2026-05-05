<?php
class Produk {
    // koneksi
    private $koneksi;

    // konstruktor
    public function __construct(){
        global $dbh;
        $this->koneksi = $dbh;
    }

    // ================== READ ==================
    public function index(){
        $sql = "SELECT produk.*, jenis.nama AS level
                FROM produk
                INNER JOIN jenis ON jenis.id = produk.idlevel
                ORDER BY produk.id DESC";
        $rs = $this->koneksi->query($sql);
        return $rs;
    }

    // ================== DETAIL ==================
    public function getProduk($id){
        $sql = "SELECT produk.*, jenis.nama AS level
                FROM produk
                INNER JOIN jenis ON jenis.id = produk.idlevel
                WHERE produk.id = ?";
        $ps = $this->koneksi->prepare($sql);
        $ps->execute([$id]);
        return $ps->fetch();
    }

    // ================== INSERT ==================
    public function simpan($data){
        $sql = "INSERT INTO produk 
                (nama, idlevel, keterangan, tahun_lulus, foto_sekolah)
                VALUES (?, ?, ?, ?, ?)";
        $ps = $this->koneksi->prepare($sql);
        $ps->execute($data);
    }

    // ================== UPDATE ==================
    public function ubah($data){
        $sql = "UPDATE produk SET
                nama = ?, 
                idlevel = ?, 
                keterangan = ?, 
                tahun_lulus = ?, 
                foto_sekolah = ?
                WHERE id = ?";
        $ps = $this->koneksi->prepare($sql);
        $ps->execute($data);
    }

    // ================== DELETE ==================
    public function hapus($id){
        $sql = "DELETE FROM produk WHERE id = ?";
        $ps = $this->koneksi->prepare($sql);
        $ps->execute([$id]);
    }

    // ================== SEARCH ==================
    public function cari($keyword){
        $sql = "SELECT produk.*, jenis.nama AS level
                FROM produk
                INNER JOIN jenis ON jenis.id = produk.idlevel
                WHERE produk.nama LIKE ?
                OR jenis.nama LIKE ?
                OR produk.keterangan LIKE ?";
        
        $ps = $this->koneksi->prepare($sql);
        $param = "%$keyword%";
        $ps->execute([$param, $param, $param]);
        return $ps;
    }
}