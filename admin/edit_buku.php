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

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM buku WHERE id_buku='$id'"));

if(isset($_POST['update'])){
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun = mysqli_real_escape_string($conn, $_POST['tahun']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    $cover = $data['cover'];

    if(isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK){
        $tmp_name = $_FILES['cover']['tmp_name'];
        $filename = basename($_FILES['cover']['name']);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];

        if(in_array($ext, $allowed)){
            $upload_dir = __DIR__ . '/../uploads/';
            if(!is_dir($upload_dir)){
                mkdir($upload_dir, 0755, true);
            }
            $target_name = uniqid('cover_', true) . '.' . $ext;
            if(move_uploaded_file($tmp_name, $upload_dir . $target_name)){
                if(!empty($cover) && file_exists(__DIR__ . '/../' . $cover)){
                    @unlink(__DIR__ . '/../' . $cover);
                }
                $cover = 'uploads/' . $target_name;
            }
        }
    }

    $cover = mysqli_real_escape_string($conn, $cover);
    mysqli_query($conn, "UPDATE buku SET 
        judul='$judul',
        penulis='$penulis',
        penerbit='$penerbit',
        tahun='$tahun',
        stok='$stok',
        cover='$cover'
        WHERE id_buku='$id'
    ");

    header("Location: data_buku.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 420px;
            margin: 60px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.08);
        }
        h2 {
            text-align: center;
            margin-bottom: 22px;
            color: #333;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #444;
        }
        input[type="text"],
        input[type="number"],
        input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }
        input[type="file"] {
            padding: 8px 12px;
        }
        .cover-preview {
            max-width: 100%;
            max-height: 180px;
            display: block;
            margin-bottom: 14px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #ddd;
        }
        .note {
            color: #666;
            font-size: 14px;
            margin-bottom: 14px;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Buku</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>Judul</label>
            <input type="text" name="judul" value="<?= htmlspecialchars($data['judul']) ?>" required>

            <label>Penulis</label>
            <input type="text" name="penulis" value="<?= htmlspecialchars($data['penulis']) ?>" required>

            <label>Penerbit</label>
            <input type="text" name="penerbit" value="<?= htmlspecialchars($data['penerbit']) ?>">

            <label>Tahun</label>
            <input type="number" name="tahun" value="<?= htmlspecialchars($data['tahun']) ?>">

            <label>Stok</label>
            <input type="number" name="stok" value="<?= htmlspecialchars($data['stok']) ?>">

            <label>Cover Saat Ini</label>
            <?php if (!empty($data['cover']) && file_exists(__DIR__ . '/../' . $data['cover'])): ?>
                <img src="../<?= htmlspecialchars($data['cover']) ?>" alt="Cover" class="cover-preview">
            <?php else: ?>
                <div class="note">Belum ada cover.</div>
            <?php endif; ?>

            <label>Upload Cover Baru</label>
            <input type="file" name="cover" accept="image/*">

            <button type="submit" name="update">Update</button>
        </form>
    </div>
</body>
</html>