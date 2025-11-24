<?php
    include '../../app.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $tittle = escapeString($_POST['tittle']);
        $author = escapeString($_POST['author']);
        $date = escapeString($_POST['date']);;
        $description = escapeString($_POST['description']);;

        $imageOld = $_FILES ['image']['tmp_name'];

        // rename file menjadi waktuy setandar internasional 
        $imageNew = time() . ".png";

        
        $storages = "../../../storages/galeri/";

        if(move_uploaded_file($imageOld,  $storages . $imageNew)){
            $qInsert = "INSERT INTO galleries (tittle, author, date, description, image) VALUES ('$tittle','$author', '$date', '$description','$imageNew')";

            mysqli_query($connect, $qInsert) or die (mysqli_error($connect));
            echo "
                <script>
                    alert('Data Berhasil Ditambah');
                    window.location.href = '../../pages/galeri/index.php';
                </script>
            ";

        }else{
            echo "
                <scrdipt>
                    alert('Data Bersahil Ditambah');
                    window.location.href = '../../pages/galeri/create.php';
                </script>
            ";
        }
    }
?>