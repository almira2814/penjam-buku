<?php
session_start();

// Cek login
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'anggota') {
    header("Location: ../auth/login.php");
    exit;
}

// Koneksi
$conn = new mysqli("localhost", "root", "", "pinjam_buku");

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Cek session id_anggota
if (!isset($_SESSION['id_anggota'])) {
    die("Session id_anggota tidak ada, silakan login ulang!");
}

// Ambil data buku
$query_buku = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0");
if (!$query_buku) {
    die("Error query buku: " . mysqli_error($conn));
}

// Simpan data buku ke array untuk digunakan berulang
$data_buku = [];
while($row = mysqli_fetch_assoc($query_buku)) {
    $data_buku[] = $row;
}

$successMessage = '';
$errorMessage = '';

// Proses pinjam
if (isset($_POST['pinjam'])) {
    $id_anggota = $_SESSION['id_anggota'];
    $id_buku = $_POST['id_buku'] ?? '';
    $tanggal_pinjam = $_POST['tanggal_pinjam'] ?? '';
    $tanggal_kembali = $_POST['tanggal_kembali'] ?? '';

    if (!empty($id_buku) && !empty($tanggal_pinjam) && !empty($tanggal_kembali)) {
        $insert = mysqli_query($conn, "INSERT INTO peminjaman (id_anggota, id_buku, tanggal_pinjam, tanggal_kembali) VALUES ('$id_anggota','$id_buku','$tanggal_pinjam','$tanggal_kembali')");

        if ($insert) {
            mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku = '$id_buku'");
            $_SESSION['success_message'] = 'Buku berhasil dipinjam! Silakan lihat status peminjaman di halaman transaksi.';
            header('Location: transaksi.php');
            exit;
        } else {
            $errorMessage = 'Gagal meminjam buku: ' . mysqli_error($conn);
        }
    } else {
        $errorMessage = 'Data belum lengkap!';
    }
}

if (isset($_SESSION['success_message'])) {
    $successMessage = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
?>

<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #74ebd5, #ACB6E5);
        margin: 0;
        padding: 0;
    }

    .container {
        width: 400px;
        margin: 80px auto;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    label {
        font-weight: bold;
        display: block;
        margin-top: 10px;
    }

    select, input {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border-radius: 6px;
        border: 1px solid #ccc;
        outline: none;
    }

    select:focus, input:focus {
        border-color: #007bff;
    }

    button {
        width: 100%;
        padding: 12px;
        margin-top: 20px;
        background: #28a745;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: #218838;
    }
</style>
<body>

<div class="container">
    <h2>Pinjam Buku</h2>

    <div style="background: #e7f3ff; border: 1px solid #b8daff; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
        <p style="margin: 0; color: #004085; font-weight: bold;">💡 Info: Untuk mengembalikan buku, klik tombol "Klik Kembalikan Buku" di atas untuk melihat daftar peminjaman Anda.</p>
    </div>

    <?php
    // Cek apakah ada buku yang tersedia
    if (count($data_buku) == 0) {
        echo '<div style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
            <p style="margin: 0; color: #856404; font-weight: bold;">⚠️ Maaf, saat ini tidak ada buku yang tersedia untuk dipinjam.</p>
        </div>';
    }
    ?>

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

    <form method="POST">
        <label>Pilih Buku</label>
        <select name="id_buku" required>
            <option value="">-- Pilih Buku --</option>
            <?php 
            $ada_buku = false;
            foreach($data_buku as $row) { 
                $ada_buku = true;
            ?>
                <option value="<?= $row['id_buku'] ?>">
                    <?= htmlspecialchars($row['judul']) ?> (Stok: <?= htmlspecialchars($row['stok']) ?>)
                </option>
            <?php } 
            if (!$ada_buku) {
                echo '<option value="" disabled>Tidak ada buku tersedia</option>';
            }
            ?>
        </select>

        <label>Tanggal Pinjam</label>
        <input type="date" name="tanggal_pinjam" required>

        <label>Tanggal Kembali</label>
        <input type="date" name="tanggal_kembali" required>

        <button type="submit" name="pinjam">Pinjam</button>
    </form>

    <div style="text-align: center; margin-top: 20px; padding-top: 20px; border-top: 1px solid #dee2e6;">
        <p style="color: #666; margin-bottom: 10px;">Butuh bantuan?</p>
        <a href="transaksi.php" style="background: #28a745; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-block; margin: 0 5px;">🔄 Klik Kembalikan Buku</a>
        <a href="data_buku.php" style="background: #6c757d; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-block; margin: 0 5px;">📚 Lihat Semua Buku</a>
    </div>
</div>

</body>