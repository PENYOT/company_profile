<?php
    // Memanggil file koneksi
    include '../../app.php';
    include 'show.php';

    $storages = "../../../storages/announcements/";

    // hapus gambar jika ada
    if(!empty($announcement->announcements_image) && file_exists($storages . $announcement->announcements_image)) {
        unlink($storages . $announcement->announcements_image);
    }

    // hapus data
    $qDelete = "DELETE FROM announcements WHERE id = '$announcement->id'";
    $result = mysqli_query($connect,$qDelete) or die(mysqli_error($connect));
        
    if($result){
        echo "
            <script>
                alert('Data Berhasil Dihapus');
                window.location.href = '../../pages/pengumuman/index.php';
            </script>
        ";
    }else{
        echo "
            <script>
                alert('Data Gagal Dihapus');
                window.location.href = '../../pages/pengumuman/index.php';
            </script>
        ";
    }
?>
