
<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $contact = escapeString($_POST['contact']);
    $email = escapeString($_POST['email']);
    $link_url = escapeString($_POST['link_url']);
    $icon = escapeString($_POST['icon']);

    $qInsert = "INSERT INTO contacts(contact, email, link_url, icon) VALUES('$contact','$email', '$link_url', '$icon')";

    mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
    echo "
    <script>
        alert('Data berhasil ditambah');
        window.location.href = '../../pages/contacs/index.php';
    </script>
    ";
}