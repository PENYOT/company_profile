<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $name = escapeString($_POST['name']);
    $telephone = escapeString($_POST['telephone']);
    $email = escapeString($_POST['email']);
    $subject = escapeString($_POST['subject']);
    $message = escapeString($_POST['message']);

    // Perbaikan: tambahkan tanda kurung penutup pada NOW()
    $qInsert = "INSERT INTO message (name, telephone, email, subject, message, created_at) 
                    VALUES ('$name','$telephone', '$email','$subject','$message', NOW())";

    if (mysqli_query($connect, $qInsert)) {
        echo "
                <script>
                    alert('Data Berhasil Ditambah');
                    window.location.href = '../../pages/pesan/index.php';
                </script>
            ";
    } else {
        echo "
                <script>
                    alert('Data Gagal Ditambah');
                    window.location.href = '../../pages/pesan/create.php';
                </script>
            ";
    }
}
