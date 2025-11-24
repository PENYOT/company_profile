<?php
include '../../app.php'; // pastikan koneksi database aktif

// Pastikan parameter ID dikirim
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "
        <script>
            alert('ID user tidak ditemukan!');
            window.location.href = 'index.php';
        </script>
    ";
    exit;
}

$id = escapeString($_GET['id']);

// Cek apakah data user masih ada sebelum dihapus
$qCheck = mysqli_query($connect, "SELECT * FROM users WHERE id='$id' LIMIT 1");
if (mysqli_num_rows($qCheck) === 0) {
    echo "
        <script>
            alert('Data user tidak ditemukan!');
            window.location.href = 'index.php';
        </script>
    ";
    exit;
}

// Ambil data user untuk hapus file image (jika ada)
$user = mysqli_fetch_assoc($qCheck);
$storagePath = '../../../storages/user/';
if (!empty($user['image']) && file_exists($storagePath . $user['image'])) {
    unlink($storagePath . $user['image']); // hapus file foto dari folder
}

// Jalankan query hapus user
$qDelete = "DELETE FROM users WHERE id='$id'";
if (mysqli_query($connect, $qDelete)) {
    echo "
        <script>
            alert('User berhasil dihapus!');
            window.location.href = 'index.php';
        </script>
    ";
} else {
    echo "
        <script>
            alert('Gagal menghapus user: " . mysqli_error($connect) . "');
            window.location.href = 'index.php';
        </script>
    ";
}
?>
