<?php
include '../../app.php';
include './show.php';

// cek apakah tombol submit ditekan
if (isset($_POST['tombol'])) {
    // escapeString : untuk menghindari inputan anomali dari user
    $name    = escapeString($_POST['name']);
    $status  = escapeString($_POST['status']);
    $rating  = escapeString($_POST['rating']);
    $message = escapeString($_POST['message']);

    $storages = "../../../storages/testimonials/";

    // default pakai data lama
    $imageNew = $testimonial->image;

    // === Upload Foto Testimonial ===
    if (!empty($_FILES['image']['tmp_name'])) {
        $imageOldTmp = $_FILES['image']['tmp_name'];
        $imageNew = time() . '.png';

        // hapus foto lama kalau ada
        if (!empty($testimonial->image) && file_exists($storages . $testimonial->image)) {
            unlink($storages . $testimonial->image);
        }

        move_uploaded_file($imageOldTmp, $storages . $imageNew);
    }

    $qUpdate = "UPDATE testimonials 
                SET name='$name', status='$status', rating='$rating', message='$message', image='$imageNew' 
                WHERE id='$testimonial->id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
            <script>
                alert('Data Berhasil Diubah');
                window.location.href = '../../pages/testimoni/index.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Data Gagal Diubah');
                window.location.href = '../../pages/testimoni/edit.php?id={$testimonial->id}';
            </script>
        ";
    }
}
