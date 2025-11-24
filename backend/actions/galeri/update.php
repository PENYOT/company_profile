<?php
include '../../app.php';
include './show.php';

// mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
if (isset($_POST['tombol'])) {
    // escapeString : untuk menghindari inputan anomali dari user
    $tittle = escapeString($_POST['tittle']);
    $author = escapeString($_POST['author']);
    $date = escapeString($_POST['date']);
    $description = escapeString($_POST['description']);


    $storages = "../../../storages/galeri/";

    // default pakai data lama
    $imageNew   = $galeri->image;

    // === Upload Logo Sekolah ===
    if (!empty($_FILES['image']['tmp_name'])) {
        $logoOld = $_FILES['image']['tmp_name'];
        $imageNew = time() . '.png';

        // hapus logo lama kalau ada
        if (!empty($galeri->image) && file_exists($storages . $galeri->image)) {
            unlink($storages . $galeri->image);
        }

        move_uploaded_file($logoOld, $storages . $imageNew);
    }

    $qUpdate = "UPDATE galleries SET tittle='$tittle', author='$author',date='$date', description='$description', image='$imageNew' WHERE id='$galeri->id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
                    <script>
                        alert('Data Berhasil Diubah');
                        window.location.href = '../../pages/galeri/index.php';
                    </script>}
                ";
    } else {
        echo "
                    <script>
                        alert('Data Gagal Diubah');
                        window.location.href = '../../pages/galeri/edit.php';
                    </script>}
                ";
    }
}
