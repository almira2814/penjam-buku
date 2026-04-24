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

$id_anggota = $_SESSION['id_anggota'] ?? 0;

$total_buku = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0"));
$total_pinjam = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_anggota = '$id_anggota'"));
$total_aktif = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_anggota = '$id_anggota' AND status = 'dipinjam'"));
$recent_query = mysqli_query($conn, "SELECT p.*, b.judul FROM peminjaman p JOIN buku b ON p.id_buku = b.id_buku WHERE p.id_anggota = '$id_anggota' ORDER BY p.id_peminjaman DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Anggota</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }
        .sidebar {
            width: 220px;
            height: 100vh;
            background: #2c3e50;
            color: white;
            position: fixed;
            padding-top: 20px;
        }
        .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background: #34495e;
        }
        .content {
            margin-left: 220px;
            padding: 30px;
            min-height: 100vh;
        }
        .welcome-card {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            color: white;
            padding: 24px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            margin-bottom: 24px;
        }
        .welcome-card h1 {
            margin: 0 0 10px;
            font-size: 28px;
        }
        .welcome-card p {
            margin: 0;
            opacity: 0.95;
            line-height: 1.6;
        }
        .cards {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }
        .box {
            flex: 1;
            background: white;
            padding: 22px;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            min-width: 220px;
            text-align: center;
        }
        .box h2 {
            margin: 0 0 10px;
            font-size: 32px;
            color: #2c3e50;
        }
        .box p {
            margin: 0;
            color: #7f8c8d;
        }
        .recent {
            background: white;
            padding: 22px;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px 10px;
            border-bottom: 1px solid #ecf0f1;
            text-align: left;
        }
        th {
            color: #2c3e50;
            font-weight: 600;
        }
        td.status {
            font-weight: 600;
        }
        td.status.dipinjam {
            color: #c0392b;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>📚 Anggota</h2>
    <a href="dashboard.php" class="active">🏠 Dashboard</a>
    <a href="data_buku.php">📚 Data Buku</a>
    <a href="pinjam_buku.php">📖 Pinjam Buku</a>
    <a href="transaksi.php">📋 Transaksi</a>
    <a href="kembalikan_buku.php">🔄 Pengembalian Buku</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<div class="content">
    <div class="welcome-card">
        <h1>Halo, <?= htmlspecialchars($_SESSION['username']); ?>!</h1>
        <p>Selamat datang di dashboard anggota. Pantau status peminjaman, lihat buku tersedia, dan kelola transaksi Anda dengan mudah.</p>
    </div>

    <div class="cards">
        <div class="box">
            <h2><?= $total_buku; ?></h2>
            <p>Buku tersedia</p>
        </div>
        <div class="box">
            <h2><?= $total_pinjam; ?></h2>
            <p>Total peminjaman</p>
        </div>
        <div class="box">
            <h2><?= $total_aktif; ?></h2>
            <p>Peminjaman aktif</p>
        </div>
    </div>

    <div class="recent">
        <h2>Transaksi Terakhir</h2>
        <table>
            <thead>
                <tr>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($recent_query) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($recent_query)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['judul']); ?></td>
                            <td><?= htmlspecialchars($row['tanggal_pinjam']); ?></td>
                            <td><?= htmlspecialchars($row['tanggal_kembali']); ?></td>
                            <td class="status <?= $row['status'] === 'dipinjam' ? 'dipinjam' : ''; ?>"><?= htmlspecialchars($row['status']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 18px; color: #7f8c8d;">Belum ada transaksi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
