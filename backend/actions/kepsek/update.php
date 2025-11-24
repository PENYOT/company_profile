<?php
    include '../../app.php';
    include './show.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $headmaster_name = escapeString($_POST['headmaster_name']);
        $headmaster_description = escapeString($_POST['headmaster_description']);
        $major = escapeString($_POST['major']);

        $imageNew = $kepsek->headmaster_photo;
        $storages = "../../../storages/kepsek/";

            // cek apkah user mengupload gambar baru
        if(!empty($_FILES['headmaster_photo']['tmp_name'])){
            $imageOld = $_FILES['headmaster_photo']['tmp_name'];
            $imageNew = time() . '.png';

            // hapus gambar lama jika ada 
            if(!empty($kepsek->headmaster_photo) && file_exists($storages . $kepsek->headmaster_photo)){
                unlink($storages . $kepsek->headmaster_photo);
            }

            // simpan gambar baru
            move_uploaded_file($imageOld,$storages . $imageNew);

        }

        $qUpdate = "UPDATE headmasters SET headmaster_name='$headmaster_name', headmaster_description='$headmaster_description', major='$major', headmaster_photo='$imageNew' WHERE id='$kepsek->id'";
       
       
        $result = mysqli_query($connect,$qUpdate) or die(mysqli_error($connect));
        if($result){        
                echo "
                    <script>
                        alert('Data Berhasil Diubah');
                        window.location.href = '../../pages/kepsek/index.php';
                    </script>}
                ";

            }else{
                echo "
                    <script>
                        alert('Data Gagal Diubah');
                        window.location.href = '../../pages/kepsek/edit.php';
                    </script>}
                ";
            }
    }
?>