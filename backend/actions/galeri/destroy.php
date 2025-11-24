<?php
    // Memenggil file koneksi
    include '../../app.php';
    include 'show.php';

    $storages = "../../../storages/galeri/";

    // hapus gambar jika ada
    if(!empty($galeri->image) && file_exists($storages . $galeri->image)) {
        unlink($storages . $galeri->image);
    }

    // hapus data
    $qDelete = "DELETE FROM galleries WHERE id = '$galeri->id'";
    $result = mysqli_query($connect,$qDelete) or die(mysqli_error($connect));
        
    if($result){
          echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href = '../../pages/galeri/index.php';
                </script>}
            ";

        }else{
            echo "
                <script>
                    alert('Data Gagal Diubah');
                    window.location.href = '../../pages/galeri/edit.php';
                </script>}
            ";
         }
?>