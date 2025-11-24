<?php
session_start();
include '../../../config/connection.php';

// Pastikan method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$email = mysqli_real_escape_string($connect, $_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Cek input
if (empty($email) || empty($password)) {
    echo "<script>alert('Email dan password wajib diisi!'); window.location.href='login.php';</script>";
    exit;
}

// Query berdasarkan email
$query = "SELECT * FROM admin WHERE email = '$email' LIMIT 1";
$result = mysqli_query($connect, $query);

if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);

    if (password_verify($password, $user['password'])) {

        // PERBAIKI NAMA KOLOM SESUAI DATABASE
        $_SESSION['user_id']   = $user['id_admin'];
        $_SESSION['username']  = $user['username'];
        $_SESSION['email']     = $user['email'];
        $_SESSION['nama']      = $user['nama_admin'];
        $_SESSION['role']      = $user['id_level']; // LEVEL ADMIN

        echo "
            <script>
                alert('Login berhasil. Selamat datang, {$user['nama_admin']}!');
                window.location.href = '../dashboard/index.php';
            </script>
        ";
        exit;

    } else {
        echo "
            <script>
                alert('Password salah!');
                window.location.href = 'login.php';
            </script>
        ";
        exit;
    }
} else {
    echo "
        <script>
            alert('Email tidak ditemukan!');
            window.location.href = 'login.php';
        </script>
    ";
}
