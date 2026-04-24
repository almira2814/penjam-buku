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

// CEK ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];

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
            if (confirm('Yakin dihapus?')) {
                window.location = 'hapus_buku.php?id=' + encodeURIComponent(<?= json_encode($id) ?>) + '&confirm=1';
            } else {
                window.location = 'data_buku.php';
            }
        </script>
        </body>
        </html>
        <?php
        exit;
    }

    $delete = mysqli_query($conn, "DELETE FROM buku WHERE id_buku='$id'");
    if ($delete) {
        $_SESSION['success_message'] = 'Buku berhasil dihapus!';
    } else {
        $_SESSION['error_message'] = 'Gagal hapus buku: ' . mysqli_error($conn);
    }

    header('Location: data_buku.php');
    exit;
}

header('Location: data_buku.php');
exit;
?>