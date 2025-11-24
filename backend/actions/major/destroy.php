<?php
    // Memanggil file koneksi
    include '../../app.php';
    include 'show.php';

    $storages = "../../../storages/majors/";

    // hapus gambar jika ada
    if(!empty($major->majors_image) && file_exists($storages . $major->majors_image)) {
        unlink($storages . $major->majors_image);
    }

    // hapus data
    $qDelete = "DELETE FROM majors WHERE id = '$major->id'";
    $result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));
        
    if($result){
        echo "
            <script>
                alert('Data Berhasil Dihapus');
                window.location.href = '../../pages/majors/index.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Data Gagal Dihapus');
                window.location.href = '../../pages/majors/index.php';
            </script>
        ";
    }
?>
