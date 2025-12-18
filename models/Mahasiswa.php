<?php

require_once __DIR__ . '/../config/Database.php';

class Mahasiswa {
    private $conn;
    private $table_name = "mahasiswa";

    public $id;
    public $nim;
    public $nama;
    public $jurusan;
    public $semester;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create - Tambah data mahasiswa
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET nim=:nim, nama=:nama, jurusan=:jurusan, semester=:semester";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->nim = htmlspecialchars(strip_tags($this->nim));
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->jurusan = htmlspecialchars(strip_tags($this->jurusan));
        $this->semester = htmlspecialchars(strip_tags($this->semester));

        // Bind values
        $stmt->bindParam(":nim", $this->nim);
        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":jurusan", $this->jurusan);
        $stmt->bindParam(":semester", $this->semester);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Read - Tampilkan data mahasiswa
    public function readAll() {
        $query = "SELECT id, nim, nama, jurusan, semester 
                  FROM " . $this->table_name . " 
                  ORDER BY id DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    // Read One - Ambil satu data mahasiswa
    public function readOne() {
        $query = "SELECT id, nim, nama, jurusan, semester 
                  FROM " . $this->table_name . " 
                  WHERE id = :id 
                  LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            $this->nim = $row['nim'];
            $this->nama = $row['nama'];
            $this->jurusan = $row['jurusan'];
            $this->semester = $row['semester'];
            return true;
        }
        return false;
    }

    // Update - Ubah data mahasiswa
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET nim=:nim, nama=:nama, jurusan=:jurusan, semester=:semester 
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->nim = htmlspecialchars(strip_tags($this->nim));
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->jurusan = htmlspecialchars(strip_tags($this->jurusan));
        $this->semester = htmlspecialchars(strip_tags($this->semester));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind values
        $stmt->bindParam(":nim", $this->nim);
        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":jurusan", $this->jurusan);
        $stmt->bindParam(":semester", $this->semester);
        $stmt->bindParam(":id", $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete - Hapus data mahasiswa
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}

