<?php
$conn = new mysqli("localhost", "root", "", "pinjam_buku");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Tambah kolom stok jika belum ada
$conn->query("ALTER TABLE buku ADD COLUMN IF NOT EXISTS stok INT NOT NULL DEFAULT 0");

// Tambah kolom cover jika belum ada
$conn->query("ALTER TABLE buku ADD COLUMN IF NOT EXISTS cover VARCHAR(255)");

echo "Kolom stok dan cover berhasil ditambahkan.";
?>