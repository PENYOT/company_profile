<?php
    // Memenggil file koneksi
    include '../../app.php';
    include 'show.php';

    $storages = "../../../storages/contact/";

    // hapus gambar jika ada
    if(!empty($contacs->image) && file_exists($storages . $contacs->image)) {
        unlink($storages . $contacs->image);
    }

    // hapus data
    $qDelete = "DELETE FROM contacts WHERE id = '$contacs->id'";
    $result = mysqli_query($connect,$qDelete) or die(mysqli_error($connect));
        
    if($result){
          echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href = '../../pages/contacs/index.php';
                </script>}
            ";

        }else{
            echo "
                <script>
                    alert('Data Gagal Diubah');
                    window.location.href = '../../pages/contacs/edit.php';
                </script>}
            ";
         }
?>