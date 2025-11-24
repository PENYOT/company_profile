<?php
include '../../app.php';
include './show.php';

// mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
if (isset($_POST['tombol'])) {
    // escapeString : untuk menghindari inputan anomali dari user
    $contact = escapeString($_POST['contact']);
    $email = escapeString($_POST['email']);
    $link_url = escapeString($_POST['link_url']);
    $icon = escapeString($_POST['icon']);
    }

    $qUpdate = "UPDATE contacts SET contact='$contact', email='$email',link_url='$link_url', icon='$icon' WHERE id='$contacs->id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
                    <script>
                        alert('Data Berhasil Diubah');
                        window.location.href = '../../pages/contacs/index.php';
                    </script>}
                ";
    } else {
        echo "
                    <script>
                        alert('Data Gagal Diubah');
                        window.location.href = '../../pages/contacs/edit.php';
                    </script>}
                ";
    }
?>
