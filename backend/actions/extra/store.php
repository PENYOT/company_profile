<?php
include '../../app.php';

// cek apakah tombol submit ditekan
if (isset($_POST['tombol'])) {
    // escapeString : untuk menghindari input anomali dari user
    $name = escapeString($_POST['name']);
    $coach = escapeString($_POST['coach']);
    $description = escapeString($_POST['description']);

    $storages = "../../../storages/extra/";
    $imageNew = null;

    // cek upload gambar
    if (!empty($_FILES['image']['tmp_name'])) {
        $imageOld = $_FILES['image']['tmp_name'];
        $imageNew = time() . ".png"; // rename file biar unik
        move_uploaded_file($imageOld, $storages . $imageNew);
    }

    // query insert
    $qInsert = "INSERT INTO extracurriculars (name, description, coach, image, created_at, updated_at) 
                VALUES ('$name','$description','$coach','$imageNew', NOW(), NOW())";

    $result = mysqli_query($connect, $qInsert) or die(mysqli_error($connect));

    if ($result) {
        echo "
            <script>
                alert('Data Berhasil Ditambah');
                window.location.href = '../../pages/extra/index.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Data Gagal Ditambah');
                window.location.href = '../../pages/extra/create.php';
            </script>
        ";
    }
}
?>
