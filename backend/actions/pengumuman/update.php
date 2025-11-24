<?php
    include '../../app.php';
    include './show.php';

    if(isset($_POST['tombol'])){
        // ambil input dari form
        $announcements_tittle = escapeString($_POST['announcements_tittle']);
        $date = escapeString($_POST['date']);
        $announcements_description = escapeString($_POST['announcements_description']);

        $imageNew = $announcement->announcements_image;
        $storages = "../../../storages/announcements/";

        // cek apakah user upload gambar baru
        if(!empty($_FILES['announcements_image']['tmp_name'])){
            $imageOld = $_FILES['announcements_image']['tmp_name'];
            $imageNew = time() . '.png';

            // hapus gambar lama jika ada
            if(!empty($announcement->announcements_image) && file_exists($storages . $announcement->announcements_image)){
                unlink($storages . $announcement->announcements_image);
            }

            // simpan gambar baru
            move_uploaded_file($imageOld, $storages . $imageNew);
        }

        // query update
        $qUpdate = "
            UPDATE announcements 
            SET 
                announcements_tittle='$announcements_tittle', 
                announcements_image='$imageNew', 
                date='$date', 
                announcements_description='$announcements_description'
            WHERE id='$announcement->id'
        ";

        $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
        if($result){        
            echo "
                <script>
                    alert('Data Berhasil Diubah');
                    window.location.href = '../../pages/announcements/index.php';
                </script>
            ";
        }else{
            echo "
                <script>
                    alert('Data Gagal Diubah');
                    window.location.href = '../../pages/announcements/edit.php?id=$announcement->id';
                </script>
            ";
        }
    }
?>
