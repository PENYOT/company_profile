<?php
// Memenggil file koneksi
include '../../app.php';
include 'show.php';

$storages = "../../../storages/abouts/";

// hapus gambar jika ada
if (!empty($abouts->school_logo) && file_exists($storages . $abouts->school_logo)) {
    unlink($storages . $abouts->school_logo);
}

// hapus gambar jika ada
if (!empty($abouts->school_banner) && file_exists($storages . $abouts->school_banner)) {
    unlink($storages . $abouts->school_banner);
}

// hapus data
$qDelete = "DELETE FROM abouts WHERE id = '$abouts->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

if ($result) {
    echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href = '../../pages/abouts/index.php';
                </script>}
            ";
} else {
    echo "
                <script>
                    alert('Data Gagal Diubah');
                    window.location.href = '../../pages/abouts/edit.php';
                </script>}
            ";
}
?>