<?php
class Jenis
{
    private $koneksi;

    public function __construct()
    {
        // PASTIKAN $dbh ADA
        global $dbh;

        if (!$dbh) {
            die("Koneksi database belum tersedia!");
        }

        $this->koneksi = $dbh;
    }

    // tampil semua data
    public function index()
    {
        $sql = "SELECT * FROM jenis ORDER BY id DESC";
        return $this->koneksi->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // ambil 1 data
    public function getById($id)
    {
        $sql = "SELECT * FROM jenis WHERE id=?";
        $ps = $this->koneksi->prepare($sql);
        $ps->execute([$id]);
        return $ps->fetch(PDO::FETCH_ASSOC);
    }

    // simpan
    public function simpan($data)
    {
        if (empty($data[1])) {
            $sql = "INSERT INTO jenis (nama) VALUES (?)";
            $ps = $this->koneksi->prepare($sql);
            return $ps->execute([$data[0]]);
        } else {
            $sql = "UPDATE jenis SET nama=? WHERE id=?";
            $ps = $this->koneksi->prepare($sql);
            return $ps->execute($data);
        }
    }

    // hapus
    public function delete($id)
    {
        $sql = "DELETE FROM jenis WHERE id=?";
        $ps = $this->koneksi->prepare($sql);
        return $ps->execute([$id]);
    }
}
