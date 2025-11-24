<?php
// Memenggil file koneksi
include '../../app.php';
include 'show.php';

$storages = "../../../storages/blogs/";

// hapus gambar jika ada
if (!empty($blogs->image) && file_exists($storages . $blogs->image)) {
    unlink($storages . $blogs->image);
}

// hapus data
$qDelete = "DELETE FROM blogs WHERE id = '$blogs->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

if ($result) {
    echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href = '../../pages/blogs/index.php';
                </script>}
            ";
} else {
    echo "
                <script>
                    alert('Data Gagal Diubah');
                    window.location.href = '../../pages/blogs/edit.php';
                </script>}
            ";
}
?>