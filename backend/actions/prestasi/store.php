<?php
    include '../../app.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $date = escapeString($_POST['date']);
        $author = escapeString($_POST['author']);
        $tittle = escapeString($_POST['tittle']);
        $description = escapeString($_POST['description']);

        $imageOld = $_FILES ['image']['tmp_name'];

        // rename file menjadi waktuy setandar internasional 
        $imageNew = time() . ".png";

        
        $storages = "../../../storages/prestasi/";

        if(move_uploaded_file($imageOld,  $storages . $imageNew)){
            $qInsert = "INSERT INTO achievements (date, author, tittle, description, image) VALUES ('$date','$author','$tittle','$description','$imageNew')";

            mysqli_query($connect, $qInsert) or die (mysqli_error($connect));
            echo "
                <script>
                    alert('Data Berhasil Ditambah');
                    window.location.href = '../../pages/prestasi/index.php';
                </script>
            ";

        }else{
            echo "
                <scrdipt>
                    alert('Data Bersahil Ditambah');
                    window.location.href = '../../pages/prestasi/create.php';
                </script>
            ";
        }
    }
?>