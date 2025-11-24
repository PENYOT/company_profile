<?php
    include '../../app.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $teachers_name = escapeString($_POST['teachers_name']);
        $jk = escapeString($_POST['jk']);
        $teachers_major = escapeString($_POST['teachers_major']);

        $imageOld = $_FILES ['teachers_photo']['tmp_name'];

        // rename file menjadi waktuy setandar internasional 
        $imageNew = time() . ".png";

        
        $storages = "../../../storages/guru/";

        if(move_uploaded_file($imageOld, $storages . $imageNew)){
            $qInsert = "INSERT INTO teachers (teachers_name, jk, teachers_major, teachers_photo) VALUES ('$teachers_name', '$jk', '$teachers_major','$imageNew')";

            mysqli_query($connect, $qInsert) or die (mysqli_error($connect));
            echo "
                <script>
                    alert('Data Berhasil Ditambah');
                    window.location.href = '../../pages/guru/index.php';
                </script>
            ";

        }else{
            echo "
                <scrdipt>
                    alert('Data Bersahil Ditambah');
                    window.location.href = '../../pages/guru/create.php';
                </script>
            ";
        }
    }
?>