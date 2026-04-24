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
$id_peminjaman = isset($_GET['id']) ? intval($_GET['id']) : 0;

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

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $id_peminjaman > 0) {
    $tanggal_kembali_aktual = $_POST['tanggal_kembali_aktual'] ?? '';

    if (empty($tanggal_kembali_aktual)) {
        $errorMessage = 'Tanggal kembali aktual harus diisi!';
    } else {
        $loanQuery = mysqli_query($conn, "SELECT tanggal_pinjam, id_buku FROM peminjaman WHERE id_peminjaman = '$id_peminjaman' AND id_anggota = '$id_anggota' AND status = 'dipinjam'");
        $loanData = mysqli_fetch_assoc($loanQuery);

        if (!$loanData) {
            $errorMessage = 'Data peminjaman tidak ditemukan atau sudah dikembalikan.';
        } elseif (strtotime($tanggal_kembali_aktual) < strtotime($loanData['tanggal_pinjam'])) {
            $errorMessage = 'Tanggal kembali tidak boleh lebih awal dari tanggal pinjam!';
        } else {
            $update = mysqli_query($conn, "UPDATE peminjaman SET status = 'dikembalikan', tanggal_kembali_aktual = '$tanggal_kembali_aktual' WHERE id_peminjaman = '$id_peminjaman'");
            if ($update) {
                mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id_buku = '{$loanData['id_buku']}'");
                $_SESSION['success_message'] = 'Buku berhasil dikembalikan!';
                header('Location: kembalikan_buku.php');
                exit;
            }
            $errorMessage = 'Gagal mengembalikan buku: ' . mysqli_error($conn);
        }
    }
}

$listQuery = mysqli_query($conn, "SELECT p.id_peminjaman, b.judul, p.tanggal_pinjam, p.tanggal_kembali FROM peminjaman p JOIN buku b ON p.id_buku = b.id_buku WHERE p.id_anggota = '$id_anggota' AND p.status = 'dipinjam'");

if ($id_peminjaman > 0) {
    $loanQuery = mysqli_query($conn, "SELECT p.*, b.judul FROM peminjaman p JOIN buku b ON p.id_buku = b.id_buku WHERE p.id_peminjaman = '$id_peminjaman' AND p.id_anggota = '$id_anggota' AND p.status = 'dipinjam'");
    $data = mysqli_fetch_assoc($loanQuery);
} else {
    $data = null;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pengembalian Buku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
        }
        .container {
            width: 95%;
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px 30px;
        }
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.08);
            padding: 24px;
            margin-bottom: 20px;
        }
        h2, h3 {
            margin-top: 0;
            color: #333;
        }
        .message {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .message-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px 10px;
            border: 1px solid #e0e0e0;
            text-align: left;
        }
        th {
            background: #007bff;
            color: white;
        }
        .button {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }
        .button-secondary {
            background: #6c757d;
        }
        .info-text {
            margin-bottom: 15px;
            padding: 12px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #28a745;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        input[type="date"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-bottom: 18px;
            box-sizing: border-box;
        }
        button[type="submit"] {
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            background: #28a745;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        button[type="submit"]:hover {
            background: #218838;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Pengembalian Buku</h2>
        <p>Di halaman ini, pilih buku yang sedang Anda pinjam untuk melakukan pengembalian.</p>
    </div>

    <?php if (!empty($successMessage)): ?>
        <div class="message message-success"><?= htmlspecialchars($successMessage) ?></div>
    <?php endif; ?>
    <?php if (!empty($errorMessage)): ?>
        <div class="message message-error"><?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>

    <?php if ($id_peminjaman === 0): ?>
        <div class="card">
            <h3>Daftar Buku yang Sedang Dipinjam</h3>
            <?php if (mysqli_num_rows($listQuery) > 0): ?>
                <table>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Aksi</th>
                    </tr>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($listQuery)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['judul']) ?></td>
                            <td><?= htmlspecialchars($row['tanggal_pinjam']) ?></td>
                            <td><?= htmlspecialchars($row['tanggal_kembali']) ?></td>
                            <td><a href="kembalikan_buku.php?id=<?= $row['id_peminjaman'] ?>" class="button">Kembalikan</a></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            <?php else: ?>
                <p>Tidak ada buku yang sedang dipinjam.</p>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="card">
            <?php if ($data): ?>
                <h3>Konfirmasi Pengembalian</h3>
                <div class="info-text">
                    <p><strong>Judul:</strong> <?= htmlspecialchars($data['judul']) ?></p>
                    <p><strong>Tanggal Pinjam:</strong> <?= htmlspecialchars($data['tanggal_pinjam']) ?></p>
                    <p><strong>Tanggal Kembali (Rencana):</strong> <?= htmlspecialchars($data['tanggal_kembali']) ?></p>
                </div>
                <form method="POST">
                    <label for="tanggal_kembali_aktual">Tanggal Kembali Aktual</label>
                    <input type="date" id="tanggal_kembali_aktual" name="tanggal_kembali_aktual" required value="<?= date('Y-m-d') ?>">
                    <button type="submit">Kembalikan Buku</button>
                </form>
            <?php else: ?>
                <p>Data peminjaman tidak ditemukan atau sudah dikembalikan.</p>
                <a href="kembalikan_buku.php" class="button button-secondary">Kembali ke Daftar</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>