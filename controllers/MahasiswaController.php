<?php

require_once __DIR__ . '/../models/Mahasiswa.php';
require_once __DIR__ . '/../config/Database.php';

class MahasiswaController {
    private $mahasiswa;
    private $database;

    public function __construct() {
        $this->database = new Database();
        $db = $this->database->getConnection();
        $this->mahasiswa = new Mahasiswa($db);
    }

    public function handleRequest() {
        $action = isset($_GET['action']) ? $_GET['action'] : 'read';
        $message = '';
        $messageType = '';

        switch($action) {
            case 'create':
                if($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $this->mahasiswa->nim = $_POST['nim'];
                    $this->mahasiswa->nama = $_POST['nama'];
                    $this->mahasiswa->jurusan = $_POST['jurusan'];
                    $this->mahasiswa->semester = $_POST['semester'];

                    if($this->mahasiswa->create()) {
                        $message = "Data mahasiswa berhasil ditambahkan!";
                        $messageType = "success";
                    } else {
                        $message = "Gagal menambahkan data mahasiswa!";
                        $messageType = "error";
                    }
                }
                break;

            case 'update':
                if(isset($_GET['id'])) {
                    $this->mahasiswa->id = $_GET['id'];
                    if($_SERVER['REQUEST_METHOD'] == 'POST') {
                        $this->mahasiswa->id = $_POST['id'];
                        $this->mahasiswa->nim = $_POST['nim'];
                        $this->mahasiswa->nama = $_POST['nama'];
                        $this->mahasiswa->jurusan = $_POST['jurusan'];
                        $this->mahasiswa->semester = $_POST['semester'];

                        if($this->mahasiswa->update()) {
                            $message = "Data mahasiswa berhasil diubah!";
                            $messageType = "success";
                        } else {
                            $message = "Gagal mengubah data mahasiswa!";
                            $messageType = "error";
                        }
                    } else {
                        $this->mahasiswa->readOne();
                    }
                }
                break;

            case 'delete':
                if(isset($_GET['id'])) {
                    $this->mahasiswa->id = $_GET['id'];
                    if($this->mahasiswa->delete()) {
                        $message = "Data mahasiswa berhasil dihapus!";
                        $messageType = "success";
                    } else {
                        $message = "Gagal menghapus data mahasiswa!";
                        $messageType = "error";
                    }
                }
                break;

            case 'read':
            default:
                // Just display the list
                break;
        }

        return [
            'action' => $action,
            'message' => $message,
            'messageType' => $messageType,
            'mahasiswa' => $this->mahasiswa,
            'data' => $this->mahasiswa->readAll()
        ];
    }
}

