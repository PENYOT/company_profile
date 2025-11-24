<?php
    include '../../app.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $headmaster_name = escapeString($_POST['headmaster_name']);
        $headmaster_description = escapeString($_POST['headmaster_description']);
        $major = escapeString($_POST['major']);

        $imageOld = $_FILES ['headmaster_photo']['tmp_name'];

        // rename file menjadi waktuy setandar internasional 
        $imageNew = time() . ".png";

        
        $storages = "../../../storages/kepsek/";

        if(move_uploaded_file($imageOld, $storages . $imageNew)){
            $qInsert = "INSERT INTO headmasters (headmaster_name, headmaster_description, major, headmaster_photo) VALUES ('$headmaster_name','$major','$headmaster_description','$imageNew')";

            mysqli_query($connect, $qInsert) or die (mysqli_error($connect));
            echo "
                <script>
                    alert('Data Berhasil Ditambah');
                    window.location.href = '../../pages/kepsek/index.php';
                </script>
            ";

        }else{
            echo "
                <scrdipt>
                    alert('Data Bersahil Ditambah');
                    window.location.href = '../../pages/kepsek/create.php';
                </script>
            ";
        }
    }
?>