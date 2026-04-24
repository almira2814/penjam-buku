<?php
session_start();

// Proteksi halaman (harus login & anggota)
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'anggota') {
    header("Location: ../auth/login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "pinjam_buku");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// SEARCH
$keyword = "";
if (isset($_GET['search'])) {
    $keyword = $_GET['search'];
    $query = mysqli_query($conn, "SELECT * FROM buku 
        WHERE judul LIKE '%$keyword%' 
        OR penulis LIKE '%$keyword%'");
} else {
    $query = mysqli_query($conn, "SELECT * FROM buku");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; }
        .container { width: 90%; margin: auto; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background: #007bff; color: white; }
        a { text-decoration: none; padding: 5px 10px; border-radius: 5px; }
        .pinjam { background: blue; color: white; }
        .search-box { margin: 10px 0; }
    </style>
</head>
<body>

<div class="container">
    <h2>📚 Data Buku (Anggota)</h2>

    <form method="GET" class="search-box">
        <input type="text" name="search" placeholder="Cari buku..." value="<?php echo $keyword; ?>">
        <button type="submit">Cari</button>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>Cover</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; while($data = mysqli_fetch_assoc($query)){ ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td>
                <?php if (!empty($data['cover']) && file_exists(__DIR__ . '/../' . $data['cover'])): ?>
                    <img src="../<?php echo htmlspecialchars($data['cover']); ?>" alt="Cover" style="max-height:80px; max-width:60px; object-fit:cover; display:block; margin:auto;">
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars($data['judul'] ?? 'N/A'); ?></td>
            <td><?php echo htmlspecialchars($data['penulis'] ?? 'N/A'); ?></td>
            <td><?php echo htmlspecialchars($data['penerbit'] ?? 'N/A'); ?></td>
            <td><?php echo htmlspecialchars($data['tahun'] ?? 'N/A'); ?></td>
            <td><?php echo htmlspecialchars($data['stok'] ?? 'N/A'); ?></td>
            <td>
                <a href="pinjam_buku.php?id=<?php echo $data['id_buku'] ?? ''; ?>" class="pinjam">Pinjam</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>