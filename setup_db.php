<?php
try {
    // Koneksi tanpa database dulu
    $pdo = new PDO('mysql:host=localhost', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Buat database
    $pdo->exec('CREATE DATABASE IF NOT EXISTS db_mahasiswa');
    echo "✓ Database 'db_mahasiswa' berhasil dibuat!\n";
    
    // Gunakan database
    $pdo->exec('USE db_mahasiswa');
    
    // Buat tabel
    $sql = "CREATE TABLE IF NOT EXISTS mahasiswa (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nim VARCHAR(20) NOT NULL,
        nama VARCHAR(100) NOT NULL,
        jurusan VARCHAR(100) NOT NULL,
        semester INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($sql);
    echo "✓ Tabel 'mahasiswa' berhasil dibuat!\n";
    
    // Cek apakah sudah ada data
    $stmt = $pdo->query("SELECT COUNT(*) FROM mahasiswa");
    $count = $stmt->fetchColumn();
    
    if($count == 0) {
        // Insert contoh data
        $pdo->exec("INSERT INTO mahasiswa (nim, nama, jurusan, semester) VALUES
            ('2021001', 'Ahmad Rizki', 'Teknik Informatika', 3),
            ('2021002', 'Siti Nurhaliza', 'Sistem Informasi', 5),
            ('2021003', 'Budi Santoso', 'Teknik Komputer', 2)");
        echo "✓ Data contoh berhasil ditambahkan!\n";
    }
    
    echo "\n✓ Setup database selesai! Aplikasi siap digunakan.\n";
    echo "✓ Akses aplikasi di: http://localhost:8000\n";
    
} catch(PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "\nPastikan MySQL/MariaDB sudah berjalan dan kredensial di config/Database.php sudah benar.\n";
}

