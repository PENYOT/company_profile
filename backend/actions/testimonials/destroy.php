<?php
include '../../app.php';
include 'show.php';

$storages = "../../../storages/testimonials/";

// hapus gambar jika ada
if (!empty($testimonial->image) && file_exists($storages . $testimonial->image)) {
    unlink($storages . $testimonial->image);
}

// hapus data
$qDelete = "DELETE FROM testimonials WHERE id = '$testimonial->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

if ($result) {
    echo "
        <script>
            alert('Data Berhasil Dihapus');
            window.location.href = '../../pages/testimoni/index.php';
        </script>
    ";
} else {
    echo "
        <script>
            alert('Data Gagal Dihapus');
            window.location.href = '../../pages/testimoni/index.php';
        </script>
    ";
}
?>