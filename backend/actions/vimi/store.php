<?php
    include '../../app.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if (isset($_POST['tombol'])) {
        // escapeString : untuk menghindari inputan anomali dari user
        $visi = escapeString($_POST['visi']);
        $misi = escapeString($_POST['misi']);

        $qInsert = "INSERT INTO vimi (visi, misi) VALUES ('$visi','$misi')";

        if (mysqli_query($connect, $qInsert) or die(mysqli_error($connect))) {
            echo "
                <script>
                    alert('Data Berhasil Ditambah');
                    window.location.href = '../../pages/vimi/index.php';
                </script>
            ";
        } else {
            echo "
                <script>
                    alert('Data Bersahil Ditambah');
                    window.location.href = '../../pages/vimi/create.php';
                </script>
            ";
        }
    }
?>