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

// CRUD
if (isset($_POST['tambah'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $access_level = $_POST['access_level'];
    mysqli_query($conn, "INSERT INTO user (username, password, access_level) VALUES ('$username', '$password', '$access_level')");
}

if (isset($_POST['edit'])) {
    $id = $_POST['id_anggota'];
    $username = $_POST['username'];
    $access_level = $_POST['access_level'];
    mysqli_query($conn, "UPDATE user SET username='$username', access_level='$access_level' WHERE id_anggota='$id'");
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM user WHERE id_anggota='$id'");
    header("Location: kelola_anggota.php");
}

// Ambil data
$query = mysqli_query($conn, "SELECT * FROM user");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Anggota</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; }
        .container { width: 90%; margin: auto; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background: #007bff; color: white; }
        a { text-decoration: none; padding: 5px 10px; border-radius: 5px; }
        .edit { background: orange; color: white; }
        .hapus { background: red; color: white; }
        form { margin: 20px 0; }
    </style>
</head>
<body>

<div class="container">
    <h2>👥 Kelola Anggota</h2>

    <!-- Form Tambah -->
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="access_level" required>
            <option value="anggota">Anggota</option>
            <option value="admin">Admin</option>
        </select>
        <button type="submit" name="tambah">Tambah</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Level</th>
            <th>Aksi</th>
        </tr>
        <?php while($data = mysqli_fetch_assoc($query)){ ?>
        <tr>
            <td><?php echo $data['id_anggota']; ?></td>
            <td><?php echo $data['username']; ?></td>
            <td><?php echo $data['access_level']; ?></td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id_anggota" value="<?php echo $data['id_anggota']; ?>">
                    <input type="text" name="username" value="<?php echo $data['username']; ?>" required>
                    <select name="access_level" required>
                        <option value="anggota" <?php if($data['access_level']=='anggota') echo 'selected'; ?>>Anggota</option>
                        <option value="admin" <?php if($data['access_level']=='admin') echo 'selected'; ?>>Admin</option>
                    </select>
                    <button type="submit" name="edit" class="edit">Edit</button>
                </form>
                <a href="?hapus=<?php echo $data['id_anggota']; ?>" class="hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>