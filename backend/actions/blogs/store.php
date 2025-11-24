<?php
include '../../app.php';

// mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
if (isset($_POST['tombol'])) {
    // escapeString : untuk menghindari inputan anomali dari user
    $tittle = escapeString($_POST['tittle']);
    $author = escapeString($_POST['author']);
    $date = escapeString($_POST['date']);
    // $update_at = escapeString($_POST['update_at']);
    $content = escapeString($_POST['content']);

    $imageOld = $_FILES['image']['tmp_name'];

    // rename file menjadi waktuy setandar internasional 
    $imageNew = time() . ".png";


    $storages = "../../../storages/blogs/";

    if (move_uploaded_file($imageOld,  $storages . $imageNew)) {
        $qInsert = "INSERT INTO blogs (date, author, tittle, content, image, update_at) 
            VALUES ('$date','$author','$tittle', '$content','$imageNew', NOW())";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        echo "
                <script>
                    alert('Data Berhasil Ditambah');
                    window.location.href = '../../pages/blogs/index.php';
                </script>
            ";
    } else {
        echo "
                <scrdipt>
                    alert('Data Bersahil Ditambah');
                    window.location.href = '../../pages/blogs/create.php';
                </script>
            ";
    }
}
