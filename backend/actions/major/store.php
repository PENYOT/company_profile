<?php
    include '../../app.php';

    // mengecek form yang dikirim apakah dengan name ="tombol"
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $majors_name       = escapeString($_POST['majors_name']);
        $major_description = escapeString($_POST['major_description']);
        $head              = escapeString($_POST['head']);

        $imageOld = $_FILES['majors_image']['tmp_name'];

        // rename file menjadi waktu standar internasional 
        $imageNew = time() . ".png";

        $storages = "../../../storages/majors/";

        if(move_uploaded_file($imageOld, $storages . $imageNew)){
            $qInsert = "INSERT INTO majors (majors_name, majors_image, major_description, head) 
                        VALUES ('$majors_name','$imageNew','$major_description','$head')";

            mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
            echo "
                <script>
                    alert('Data Berhasil Ditambah');
                    window.location.href = '../../pages/major/index.php';
                </script>
            ";
        }else{
            echo "
                <script>
                    alert('Data Gagal Ditambah');
                    window.location.href = '../../pages/major/create.php';
                </script>
            ";
        }
    }
?>
