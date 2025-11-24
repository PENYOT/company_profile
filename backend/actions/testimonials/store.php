<?php
include '../../app.php';

// cek apakah form dikirim
if (isset($_POST['tombol'])) {
    // amankan input
    $name    = escapeString($_POST['name']);
    $rating  = escapeString($_POST['rating']);
    $status  = escapeString($_POST['status']);
    $message = escapeString($_POST['message']);

    $imageOld = $_FILES['image']['tmp_name'];
    $imageNew = time() . ".png"; // nama file unik

    $storages = "../../../storages/testimonials/";

    if (move_uploaded_file($imageOld, $storages . $imageNew)) {
        $qInsert = "INSERT INTO testimonials (name, rating, status, message, image) 
                    VALUES ('$name','$rating','$status','$message','$imageNew')";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        echo "
            <script>
                alert('Data Berhasil Ditambah');
                window.location.href = '../../pages/testimoni/index.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Upload gambar gagal, data tidak tersimpan');
                window.location.href = '../../pages/testimoni/create.php';
            </script>
        ";
    }
}
?>
