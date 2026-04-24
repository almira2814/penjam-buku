<?php
ob_start(); // Buffer output
$conn = new mysqli("localhost", "root", "", "pinjam_buku");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
session_start();
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$level    = $_POST['level'] ?? '';

// Debug awal
echo "Username: $username, Password: $password, Level: $level<br>";

// Validasi input
if(empty($username) || empty($password) || empty($level)){
    echo "<script>
            alert('Username, password, dan role harus diisi!');
            window.location='../auth/login.php';
          </script>";
    exit;
}

// Gunakan prepared statement untuk keamanan
$stmt = $conn->prepare("SELECT * FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$data  = $result->fetch_assoc();
$stmt->close();

echo "Data ditemukan: " . ($data ? 'Ya' : 'Tidak') . "<br>";
if($data) {
    echo "Access Level: " . $data['access_level'] . "<br>";
    echo "Password DB: " . substr($data['password'], 0, 10) . "...<br>"; // Tampilkan sebagian
}

if($data){
    // Sementara gunakan == untuk test
    if($password == $data['password'] || password_verify($password, $data['password'])){
        // Cek apakah role sesuai
        if($data['access_level'] == $level){
            session_regenerate_id(true);

            $_SESSION['username'] = $data['username'];
            $_SESSION['id_anggota'] = $data['id_anggota'];
            $_SESSION['level']    = $data['access_level'];

            // Redirect sesuai role
            if($level == "admin"){
                header("Location: ../admin/dashboard_admin.php");
            } else if($level == "anggota"){
                header("Location: ../anggota/dashboard.php");
            }
            exit();
        } else {
            echo "Role tidak sesuai<br>";
        }
    } else {
        echo "Password salah<br>";
    }
} else {
    echo "Username tidak ditemukan<br>";
}

ob_end_flush();
?>