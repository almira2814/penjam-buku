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

// Hitung data
$total_buku = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM buku"));
$total_user = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM user"));
$total_peminjaman = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peminjaman"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <style>
        body {
            margin: 0;
            font-family: Arial;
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
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 12px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background: #34495e;
        }
        .content {
            margin-left: 220px;
            padding: 30px;
            min-height: 100vh;
            background: #f4f6f9;
        }
        .welcome-card {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            color: white;
            padding: 24px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            margin-bottom: 24px;
        }
        .welcome-card h3 {
            margin: 0 0 10px;
            font-size: 24px;
        }
        .welcome-card p {
            margin: 0;
            opacity: 0.95;
            line-height: 1.6;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        .cards {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .box {
            flex: 1;
            background: #3498db;
            color: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            min-width: 200px;
        }
        .box:nth-child(2){
            background: #2ecc71;
        }
        .box:nth-child(3){
            background: #e67e22;
        }
        h1 {
            margin-top: 0;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>📚 Admin</h2>
    <a href="dashboard_admin.php">🏠 Dashboard</a>
    <a href="data_buku.php">📖 Data Buku</a>
    <a href="kelola_anggota.php">👤 Data User</a>
    <a href="peminjaman.php">🔄 Peminjaman</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<div class="content">
    <h1>Dashboard Admin</h1>

    <div class="welcome-card">
        <h3>Halo, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h3>
        <p>Selamat datang di sistem perpustakaan. Semua data ada di genggamanmu sekarang.</p>
    </div>

    <div class="cards">
        <div class="box">
            <h2><?php echo $total_buku; ?></h2>
            <p>Total Buku</p>
        </div>
        <div class="box">
            <h2><?php echo $total_user; ?></h2>
            <p>Total User</p>
        </div>
        <div class="box">
            <h2><?php echo $total_peminjaman; ?></h2>
            <p>Total Peminjaman</p>
        </div>
    </div>

</div>

</body>
</html>