<?php
    // Memenggil file koneksi
    include '../../app.php';
    include 'show.php';

    $storages = "../../../storages/guru/";

    // hapus gambar jika ada
    if(!empty($guru->icon) && file_exists($storages . $guru->icon)) {
        unlink($storages . $guru->icon);
    }

    // hapus data
    $qDelete = "DELETE FROM teachers WHERE id = '$guru->id'";
    $result = mysqli_query($connect,$qDelete) or die(mysqli_error($connect));
        
    if($result){
          echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href = '../../pages/guru/index.php';
                </script>}
            ";

        }else{
            echo "
                <script>
                    alert('Data Gagal Diubah');
                    window.location.href = '../../pages/guru/edit.php';
                </script>}
            ";
         }

    // if(isset($_GET['id'])){
    //     $id = $_GET['id'];
    //     // query ambil data berdasarkan id
    //     $qSearch = " SELECT * FROM abouts WHERE id='$id'";
    //     $resSearch = mysqli_query($connect, $qSearch) or die(mysqli_error($connect));
    //     $dataLama =mysqli_fetch_object($resSearch);

    //     // pathgambar buat menampung foto lama yang akan di cek dan dihapus 
    //     $pathGambar = "../../../storages/abouts/" . $dataLama->gambar;
    //     // cek jika file gambar ada di folder foto
    //     if(file_exists($pathGambar)){
    //         // hapus file gambar
    //         unlink($pathGambar);
    //     }

    //     $qDelete = "DELETE  FROM abouts WHERE id='$id'";
    //     $resDelete = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

    //     if($resDelete){
    //         echo"
    //             <script>
    //                 alert('Data Berhasil Dihapus');
    //                 window.location.href = 'index.php';
    //             </script>
    //         ";
    //     }
    // }
?>