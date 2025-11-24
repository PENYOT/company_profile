<?php
include '../../app.php';
include './show.php';

// mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
if (isset($_POST['tombol'])) {
    // escapeString : untuk menghindari inputan anomali dari user
    $tittle = escapeString($_POST['tittle']);
    $author = escapeString($_POST['author']);
    $date = escapeString($_POST['date']);
    $content = escapeString($_POST['content']);


    $storages = "../../../storages/blogs/";

    // default pakai data lama
    $imageNew   = $blogs->image;

    // === Upload Logo Sekolah ===
    if (!empty($_FILES['image']['tmp_name'])) {
        $logoOld = $_FILES['image']['tmp_name'];
        $imageNew = time() . '.png';

        // hapus logo lama kalau ada
        if (!empty($blogs->image) && file_exists($storages . $blogs->image)) {
            unlink($storages . $blogs->image);
        }

        move_uploaded_file($logoOld, $storages . $imageNew);
    }

    $qUpdate = "UPDATE blogs SET tittle='$tittle', author='$author',date='$date', content='$content',image='$imageNew' WHERE id='$blogs->id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
                    <script>
                        alert('Data Berhasil Diubah');
                        window.location.href = '../../pages/blogs/index.php';
                    </script>}
                ";
    } else {
        echo "
                    <script>
                        alert('Data Gagal Diubah');
                        window.location.href = '../../pages/blogs/edit.php';
                    </script>}
                ";
    }
}
