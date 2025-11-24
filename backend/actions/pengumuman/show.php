<?php

if (!isset($_GET['id'])) {
    echo "
            <script>
                alert('Tidak bisa memilih ID ini');
                window.location.href = '../../pages/kepsek/index.php';
            </script>
        ";
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM announcements WHERE id = '$id'";
$result = mysqli_query($connect, $qSelect) or die(mysqli_error($connect));

$announcement = $result->fetch_object();
if (!$announcement) {
    echo "data tidak ditemukan";
}
