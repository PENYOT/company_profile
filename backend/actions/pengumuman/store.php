<?php
    include '../../app.php';

    // mengecek form yang dikirim apakah dengan name ="tombol"
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $announcements_tittle = escapeString($_POST['announcements_tittle']);
        $date = escapeString($_POST['date']);
        $announcements_description = escapeString($_POST['announcements_description']);

        $imageOld = $_FILES['announcements_image']['tmp_name'];

        // rename file jadi waktu standar internasional
        $imageNew = time() . ".png";

        $storages = "../../../storages/pengumuman/";

        if(move_uploaded_file($imageOld, $storages . $imageNew)){
            $qInsert = "INSERT INTO announcements 
                (announcements_tittle, announcements_image, date, announcements_description) 
                VALUES 
                ('$announcements_tittle', '$imageNew', '$date', '$announcements_description')";

            mysqli_query($connect, $qInsert) or die(mysqli_error($connect));

            echo "
                <script>
                    alert('Data Berhasil Ditambah');
                    window.location.href = '../../pages/pengumuman/index.php';
                </script>
            ";
        }else{
            echo "
                <script>
                    alert('Gagal Upload Gambar');
                    window.location.href = '../../pages/pengumuman/create.php';
                </script>
            ";
        }
    }
?>
