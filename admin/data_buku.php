<?php
session_start();

// Proteksi halaman (harus login & admin)
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "pinjam_buku");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$successMessage = '';
$errorMessage = '';
if (isset($_SESSION['success_message'])) {
    $successMessage = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
if (isset($_SESSION['error_message'])) {
    $errorMessage = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}

// SEARCH
$keyword = "";
if(isset($_GET['search'])){
    $keyword = mysqli_real_escape_string($conn, $_GET['search']);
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
        .tambah { background: green; color: white; }
        .edit { background: orange; color: white; }
        .hapus { background: red; color: white; }
        .search-box { margin: 10px 0; }
    </style>
</head>
<body>

<div class="container">
    <h2>📚 Data Buku (Admin)</h2>

    <?php if (!empty($successMessage)): ?>
        <div style="background: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
            <?= htmlspecialchars($successMessage) ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($errorMessage)): ?>
        <div style="background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
            <?= htmlspecialchars($errorMessage) ?>
        </div>
    <?php endif; ?>

    <a href="tambah_buku.php" class="tambah">+ Tambah Buku</a>

    <form method="GET" class="search-box">
        <input type="text" name="search" placeholder="Cari buku..." value="<?= $keyword ?>">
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
            <td><?= $no++ ?></td>
            <td>
                <?php if (!empty($data['cover']) && file_exists(__DIR__ . '/../' . $data['cover'])): ?>
                    <img src="../<?= htmlspecialchars($data['cover']) ?>" alt="Cover" style="max-height:80px; max-width:60px; object-fit:cover; display:block; margin:auto;">
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($data['judul']) ?></td>
            <td><?= htmlspecialchars($data['penulis']) ?></td>
            <td><?= htmlspecialchars($data['penerbit']) ?></td>
            <td><?= htmlspecialchars($data['tahun']) ?></td>
            <td><?= htmlspecialchars($data['stok']) ?></td>
            <td>
                <a href="edit_buku.php?id=<?= $data['id_buku'] ?>" class="edit">Edit</a>
                <a href="hapus_buku.php?id=<?= $data['id_buku'] ?>" class="hapus">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>