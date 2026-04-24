<?php
session_start();

// Proteksi admin
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "pinjam_buku");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 🔥 QUERY
$query = "
    SELECT p.*, u.username, b.judul
    FROM peminjaman p
    JOIN user u ON p.id_anggota = u.id_anggota
    JOIN buku b ON p.id_buku = b.id_buku
";

$data = mysqli_query($conn, $query) or die("Error: " . mysqli_error($conn));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Peminjaman</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
        }
        h2 {
            text-align: center;
        }
        table {
            border-collapse: collapse;
            width: 90%;
            margin: auto;
            background: white;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        th {
            background: #3498db;
            color: white;
        }
        tr:nth-child(even){
            background: #ecf0f1;
        }
    </style>
</head>
<body>

<h2>🔄 Data Peminjaman</h2>

<table border="1">
<tr>
    <th>No</th>
    <th>Nama User</th>
    <th>Judul Buku</th>
    <th>Tanggal Pinjam</th>
    <th>Tanggal Kembali</th>
    <th>Status</th>
</tr>

<?php
$no=1;
while($d = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['username'] ?></td>
    <td><?= $d['judul'] ?></td>
    <td><?= $d['tanggal_pinjam'] ?></td>
    <td><?= $d['tanggal_kembali'] ?></td>
    <td><?= $d['status'] ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>