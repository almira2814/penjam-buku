<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "pinjam_buku");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if(isset($_POST['simpan'])){
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun = mysqli_real_escape_string($conn, $_POST['tahun']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    $cover = '';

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
                $cover = 'uploads/' . $target_name;
            }
        }
    }

    $cover = mysqli_real_escape_string($conn, $cover);
    mysqli_query($conn, "INSERT INTO buku (judul, penulis, penerbit, tahun, stok, cover) VALUES('$judul', '$penulis', '$penerbit', '$tahun', '$stok', '$cover')");
    header("Location: data_buku.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
        }

        .container {
            width: 400px;
            margin: 60px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 8px;
            margin: 6px 0 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Tambah Buku</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Judul</label>
        <input type="text" name="judul" required>

        <label>Penulis</label>
        <input type="text" name="penulis" required>

        <label>Penerbit</label>
        <input type="text" name="penerbit">

        <label>Tahun</label>
        <input type="number" name="tahun">

        <label>Stok</label>
        <input type="number" name="stok">

        <label>Cover</label>
        <input type="file" name="cover" accept="image/*">

        <button type="submit" name="simpan">Simpan</button>
    </form>
</div>

</body>
</html>