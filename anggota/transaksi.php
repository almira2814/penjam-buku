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

$id_anggota = $_SESSION['id_anggota'];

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

// Ambil data transaksi peminjaman anggota
$query = mysqli_query($conn, "SELECT p.*, b.judul, b.penulis FROM peminjaman p JOIN buku b ON p.id_buku = b.id_buku WHERE p.id_anggota = '$id_anggota'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Peminjaman</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; }
        .container { width: 90%; margin: auto; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background: #007bff; color: white; }
        a { text-decoration: none; padding: 5px 10px; border-radius: 5px; }
        .kembalikan { background: green; color: white; }
        .hapus { background: red; color: white; }
    </style>
</head>
<body>

<div class="container">
    <h2>📋 Transaksi Peminjaman</h2>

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

    <table>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Tanggal Kembali Aktual</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; while($data = mysqli_fetch_assoc($query)){ ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($data['judul']); ?></td>
            <td><?php echo htmlspecialchars($data['penulis']); ?></td>
            <td><?php echo htmlspecialchars($data['tanggal_pinjam']); ?></td>
            <td><?php echo htmlspecialchars($data['tanggal_kembali']); ?></td>
            <td><?php echo htmlspecialchars($data['tanggal_kembali_aktual'] ?? '-'); ?></td>
            <td><?php echo htmlspecialchars($data['status']); ?></td>
            <td>
                <?php if($data['status'] == 'dipinjam'){ ?>
                    <a href="kembalikan_buku.php?id=<?php echo $data['id_peminjaman']; ?>" class="kembalikan">Kembalikan</a>
                    <a href="transaksi.php?hapus=<?php echo $data['id_peminjaman']; ?>" class="hapus">Batalkan</a>
                <?php } else { ?>
                    -
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>

<?php
// Hapus transaksi (batalkan peminjaman)
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    
    if (!isset($_GET['confirm'])) {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Konfirmasi Hapus</title>
        </head>
        <body>
        <script>
            if (confirm('Yakin batalkan peminjaman?')) {
                window.location = 'transaksi.php?hapus=' + encodeURIComponent(<?= json_encode($id) ?>) + '&confirm=1';
            } else {
                window.location = 'transaksi.php';
            }
        </script>
        </body>
        </html>
        <?php
        exit;
    }
    
    $delete = mysqli_query($conn, "DELETE FROM peminjaman WHERE id_peminjaman='$id' AND id_anggota='$id_anggota'");
    if ($delete) {
        $_SESSION['success_message'] = 'Peminjaman berhasil dibatalkan!';
    } else {
        $_SESSION['error_message'] = 'Gagal membatalkan peminjaman: ' . mysqli_error($conn);
    }
    
    header('Location: transaksi.php');
    exit;
}
?>