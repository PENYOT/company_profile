<?php
include '../../app.php';
include './show.php'; // di sini $extra = data extracurriculars by id

if (isset($_POST['tombol'])) {
    // Ambil data dari form
    $name        = escapeString($_POST['name']);
    $coach       = escapeString($_POST['coach']);
    $description = escapeString($_POST['description']);

    $storages = "../../../storages/extra/";

    // Default pakai gambar lama
    $imageNew = $extra->image;

    // Jika ada upload gambar baru
    if (!empty($_FILES['image']['tmp_name'])) {
        $imageTmp = $_FILES['image']['tmp_name'];
        $imageNew = time() . ".png";

        // hapus file lama kalau ada
        if (!empty($extra->image) && file_exists($storages . $extra->image)) {
            unlink($storages . $extra->image);
        }

        move_uploaded_file($imageTmp, $storages . $imageNew);
    }

    // Query update
    $qUpdate = "UPDATE extracurriculars 
                SET name='$name', coach='$coach', description='$description', image='$imageNew', updated_at = NOW() 
                WHERE id='$extra->id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));

    if ($result) {
        echo "
            <script>
                alert('Data Berhasil Diubah');
                window.location.href = '../../pages/extra/index.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Data Gagal Diubah');
                window.location.href = '../../pages/extra/edit.php?id=$extra->id';
            </script>
        ";
    }
}
?>
