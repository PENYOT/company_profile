<?php
include '../../app.php';

// Ambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $query = "DELETE FROM user_activities WHERE id = $id";
    $delete = mysqli_query($connect, $query);

    if ($delete) {
        echo "<script>
            alert('Data aktivitas berhasil dihapus!');
            window.location.href='../../pages/users_activiti/index.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data!');
            window.location.href='../../pages/users_activiti/index.php';
        </script>";
    }
} else {
    echo "<script>
        alert('ID tidak valid!');
        window.location.href='../../pages/users_activiti/index.php';
    </script>";
}
?>
