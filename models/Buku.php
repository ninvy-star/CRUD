<?php
class Daftar_Buku {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        return $this->conn->query("SELECT * FROM Daftar_Buku");
    }

    public function getById($id) {
        return $this->conn->query("SELECT * FROM Daftar_Buku WHERE id_buku=$id");
    }

    public function create($judul, $tahun_terbit, $genre, $bahasa, $harga, $stok) {
        return $this->conn->query("INSERT INTO Daftar_Buku (judul, tahun_terbit, genre, bahasa, harga, stok) 
            VALUES('$judul', '$tahun_terbit', '$genre', '$bahasa', '$harga', '$stok')");
    }

    public function update($id, $judul, $tahun_terbit, $genre, $bahasa, $harga, $stok) {
        return $this->conn->query("UPDATE Daftar_Buku SET 
            judul='$judul', 
            tahun_terbit='$tahun_terbit', 
            genre='$genre', 
            bahasa='$bahasa', 
            harga='$harga', 
            stok='$stok' 
            WHERE id_buku=$id");
    }

    public function delete($id) {
        return $this->conn->query("DELETE FROM Daftar_Buku WHERE id_buku=$id");
    }
}
?>