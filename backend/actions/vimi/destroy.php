<?php
    // Memenggil file koneksi
    include '../../app.php';
    include 'show.php';

    // hapus data
    $qDelete = "DELETE FROM vimi WHERE id = '$vimi->id'";
    $result = mysqli_query($connect,$qDelete) or die(mysqli_error($connect));
        
    if($result){
          echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href = '../../pages/vimi/index.php';
                </script>}
            ";

        }else{
            echo "
                <script>
                    alert('Data Gagal Diubah');
                    window.location.href = '../../pages/vimi/edit.php';
                </script>}
            ";
         }

?>