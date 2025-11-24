<?php
include '../../../app.php';

$id = $_GET['id'];
$qdelete = "DELETE FROM message WHERE id = '$id'";

if (mysqli_query($connect, $qdelete)) {
    echo "<script>
        alert('Pesan berhasil dihapus');
        window.location.href='../../pages/pesan/index.php';
    </script>";
} else {
    echo "Error: " . mysqli_error($connect);
}
?>
