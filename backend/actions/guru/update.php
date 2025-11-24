<?php
    include '../../app.php';
    include './show.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $teachers_name = escapeString($_POST['teachers_name']);
        $jk = escapeString($_POST['jk']);
        $teachers_major = escapeString($_POST['teachers_major']);

        $imageNew = $guru->teachers_photo;
        $storages = "../../../storages/guru/";

            // cek apkah user mengupload gambar baru
        if(!empty($_FILES['teachers_photo']['tmp_name'])){
            $imageOld = $_FILES['teachers_photo']['tmp_name'];
            $imageNew = time() . '.png';

            // hapus gambar lama jika ada 
            if(!empty($guru->teachers_photo && file_exists($storages . $guru->teachers_photo))) {
                unlink($storages . $guru->teachers_photo);
            }

            // simpan gambar baru
            move_uploaded_file($imageOld,$storages . $imageNew);

        }

        $qUpdate = "UPDATE teachers SET teachers_name='$teachers_name', jk='$jk', teachers_major='$teachers_major', teachers_photo='$imageNew' WHERE id='$guru->id'";
       
       
        $result = mysqli_query($connect,$qUpdate) or die(mysqli_error($connect));
        if($result){        
                echo "
                    <script>
                        alert('Data Berhasil Diubah');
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
    }
?>