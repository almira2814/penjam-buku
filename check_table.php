<?php
$conn = new mysqli("localhost", "root", "", "pinjam_buku");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Cek kolom tabel buku
$result = $conn->query("DESCRIBE buku");

echo "<h2>Struktur Tabel Buku</h2>";
echo "<table border='1'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "<td>" . $row['Default'] . "</td>";
    echo "<td>" . $row['Extra'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Jika stok tidak ada, tambah
$cek = $conn->query("SHOW COLUMNS FROM buku LIKE 'stok'");
if ($cek->num_rows == 0) {
    $conn->query("ALTER TABLE buku ADD COLUMN stok INT NOT NULL DEFAULT 0");
    echo "<p>Kolom stok ditambahkan.</p>";
} else {
    echo "<p>Kolom stok sudah ada.</p>";
}
?>