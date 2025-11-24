<?php
    include '../../app.php';
    include './show.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $icon = escapeString($_POST['icon']);
        $tittle = escapeString($_POST['tittle']);
        $link_url = escapeString($_POST['link_url']);

        $qUpdate = "UPDATE social_media SET icon='$icon', tittle='$tittle', link_url='$link_url' WHERE id='$socmeds->id'";
       
       
        $result = mysqli_query($connect,$qUpdate) or die(mysqli_error($connect));
        if($result){        
                echo "
                    <script>
                        alert('Data Berhasil Diubah');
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
    }
?>