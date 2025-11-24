<?php
include '../../app.php'; // pastikan koneksi & fungsi sudah disertakan

// Cek apakah parameter id dikirim
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "
        <script>
            alert('ID user tidak ditemukan!');
            window.location.href = '../../pages/User/index.php';
        </script>
    ";
    exit;
}

$id = mysqli_real_escape_string($connect, $_GET['id']);

// Ambil data user berdasarkan ID
$qSelect = "SELECT * FROM users WHERE id = '$id' LIMIT 1";
$result = mysqli_query($connect, $qSelect);

if (!$result || mysqli_num_rows($result) === 0) {
    echo "
        <script>
            alert('Data user tidak ditemukan!');
            window.location.href = '../../pages/User/index.php';
        </script>
    ";
    exit;
}

// Ambil hasil data user
$user = mysqli_fetch_object($result);
?>
