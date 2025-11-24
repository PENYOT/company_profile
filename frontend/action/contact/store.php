    <?php
    include '../../../config/connection.php';
    include '../../../config/escapeString.php';

    if (isset($_POST['tombol'])) {
        // Bersihkan input
        $name    = escapeString($_POST['name']);
        $email   = escapeString($_POST['email']);
        $subject = escapeString($_POST['subject']);
        $phone   = escapeString($_POST['telephone']); // pastikan sesuai dengan form
        $message = escapeString($_POST['message']);

        // Insert ke tabel message
        $qInsert = "INSERT INTO message (name, email, subject, telephone, message,  created_at) 
                    VALUES ('$name', '$email', '$subject', '$phone', '$message', NOW())";

        if (mysqli_query($connect, $qInsert)) {
            echo "
                <script>
                    alert('Pesan berhasil dikirim.');
                    window.location.href = '../../pages/index.php';
                </script>
            ";
        } else {
            echo "
                <script>
                    alert('Gagal mengirim pesan: " . mysqli_error($connect) . "');
                    window.location.href = '../../pages/index.php';
                </script>
            ";
        }
    }
    ?>
