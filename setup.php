<?php
// Setup database dan tabel untuk proyek pinjam_buku
$conn = new mysqli("localhost", "root", "", "pinjam_buku");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Buat tabel user
$conn->query("CREATE TABLE IF NOT EXISTS user (
    id_anggota INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    access_level ENUM('admin', 'anggota') NOT NULL DEFAULT 'anggota'
)");

// Buat tabel buku
$conn->query("CREATE TABLE IF NOT EXISTS buku (
    id_buku INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    penulis VARCHAR(255) NOT NULL,
    penerbit VARCHAR(255),
    tahun YEAR,
    stok INT NOT NULL DEFAULT 0
)");

// Buat tabel peminjaman
$conn->query("CREATE TABLE IF NOT EXISTS peminjaman (
    id_peminjaman INT AUTO_INCREMENT PRIMARY KEY,
    id_anggota INT NOT NULL,
    id_buku INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE NOT NULL,
    tanggal_kembali_aktual DATE,
    status ENUM('dipinjam', 'dikembalikan') DEFAULT 'dipinjam',
    FOREIGN KEY (id_anggota) REFERENCES user(id_anggota),
    FOREIGN KEY (id_buku) REFERENCES buku(id_buku)
)");

// Insert data contoh
$conn->query("INSERT IGNORE INTO user (username, password, access_level) VALUES ('admin', '" . password_hash('admin123', PASSWORD_DEFAULT) . "', 'admin')");
$conn->query("INSERT IGNORE INTO user (username, password, access_level) VALUES ('anggota1', '" . password_hash('pass123', PASSWORD_DEFAULT) . "', 'anggota')");
$conn->query("INSERT IGNORE INTO buku (judul, penulis, penerbit, tahun, stok) VALUES ('Belajar PHP', 'John Doe', 'Penerbit A', 2023, 10)");
$conn->query("INSERT IGNORE INTO buku (judul, penulis, penerbit, tahun, stok) VALUES ('Database MySQL', 'Jane Smith', 'Penerbit B', 2022, 5)");

echo "Setup selesai! Tabel dan data contoh telah dibuat.";
?>