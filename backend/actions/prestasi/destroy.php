<?php
session_start();
include '../../app.php';

$id = $_GET['id'];
$table = 'prestasi'; // sesuaikan dengan tabel kamu

// Cek role user
$role = $_SESSION['role'];
$username = $_SESSION['username'];

// Kalau staff → buat request approval
if ($role === 'staff') {
    $query = "INSERT INTO delete_requests (table_name, record_id, requested_by, status, created_at)
              VALUES ('$table', '$id', '$username', 'pending', NOW())";
    mysqli_query($connect, $query) or die(mysqli_error($connect));

    $_SESSION['success'] = "Permintaan hapus telah dikirim ke admin untuk disetujui.";
    header("Location: ../../pages/$table/index.php");
    exit;
}

// Kalau admin → langsung hapus
if ($role === 'admin') {
    $query = "DELETE FROM $table WHERE id = $id";
    mysqli_query($connect, $query) or die(mysqli_error($connect));

    $_SESSION['success'] = "Data berhasil dihapus.";
    header("Location: ../$table/index.php");
    exit;
}
?>
