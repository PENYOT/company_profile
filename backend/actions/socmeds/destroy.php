<?php
    // Memenggil file koneksi
    include '../../app.php';
    include 'show.php';

    $storages = "../../../storages/socmeds/";

    // hapus gambar jika ada
    if(!empty($socmeds->icon) && file_exists($storages . $socmeds->icon)) {
        unlink($storages . $socmeds->icon);
    }

    // hapus data
    $qDelete = "DELETE FROM social_media WHERE id = '$socmeds->id'";
    $result = mysqli_query($connect,$qDelete) or die(mysqli_error($connect));
        
    if($result){
          echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href = '../../pages/socmeds/index.php';
                </script>}
            ";

        }else{
            echo "
                <script>
                    alert('Data Gagal Diubah');
                    window.location.href = '../../pages/socmeds/edit.php';
                </script>}
            ";
         }

?>