<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #cfdff7;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .login-box {
        background: white;
        padding: 30px;
        border-radius: 10px;
        width: 300px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        text-align: center;
    }

    h2 {
        margin-bottom: 20px;
        color: #2c3e50;
    }

    input {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    button {
        width: 100%;
        padding: 10px;
        background: #1e6797;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
    }

    button:hover {
        background: #2980b9;
    }
</style>

</head>
<body>

<div class="login-box">
    <h2>Selamat Datang Di Perpustakaan </h2>

    <form method="POST" action="proses_login.php">
    <input type="text" name="username" placeholder="Username" required>
    
    <input type="password" name="password" placeholder="Password" required>

    <select name="level" required>
        <option value="">Pilih Login Sebagai</option>
        <option value="admin">Admin</option>
        <option value="anggota">Anggota</option>
    </select>

    <br><br>
    <button type="submit">Masuk</button>
</form>
</div>

</body>
</html>