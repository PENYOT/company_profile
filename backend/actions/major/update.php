<?php
include '../../app.php';
include './show.php';

// mengecek form yang dikirim apakah dengan name ="tombol"
if (isset($_POST['tombol'])) {
    // escapeString : untuk menghindari inputan anomali dari user
    $majors_name = escapeString($_POST['majors_name']);
    $major_description = escapeString($_POST['major_description']);
    $head = escapeString($_POST['head']);

    $storages = "../../../storages/majors/";

    // default pakai data lama
    $imageNew = $major->majors_image;

    // === Upload gambar baru jika ada ===
    if (!empty($_FILES['majors_image']['tmp_name'])) {
        $imageOld = $_FILES['majors_image']['tmp_name'];
        $imageNew = time() . '.png';

        // hapus gambar lama kalau ada
        if (!empty($major->majors_image) && file_exists($storages . $major->majors_image)) {
            unlink($storages . $major->majors_image);
        }

        move_uploaded_file($imageOld, $storages . $imageNew);
    }

    $qUpdate = "UPDATE majors 
                SET majors_name='$majors_name', 
                    major_description='$major_description', 
                    head='$head', 
                    majors_image='$imageNew' 
                WHERE id='$major->id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
            <script>
                alert('Data Berhasil Diubah');
                window.location.href = '../../pages/major/index.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Data Gagal Diubah');
                window.location.href = '../../pages/major/edit.php';
            </script>
        ";
    }
}
?>
