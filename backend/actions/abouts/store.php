<?php
include '../../app.php'; // koneksi ke database

// cek apakah tombol simpan ditekan
if (isset($_POST['save'])) {
    // ambil data dari form
    $school_name        = escapeString($_POST['school_name']);
    $school_tagline     = escapeString( $_POST['school_tagline']);
    $school_description = escapeString( $_POST['school_description']);
    $since              = escapeString( $_POST['since']);
    $alamat             = escapeString( $_POST['alamat']);

    // folder penyimpanan file
    $uploadDir = "../../../storages/abouts/";

    // proses upload logo
    $school_logo = null;
    if (!empty($_FILES['school_logo']['name'])) {
        $extLogo = pathinfo($_FILES['school_logo']['name'], PATHINFO_EXTENSION);
        $school_logo = time() . ".png" . $extLogo;
        move_uploaded_file($_FILES['school_logo']['tmp_name'], $uploadDir . $school_logo);
    }

    // proses upload banner
    $school_banner = null;
    if (!empty($_FILES['school_banner']['name'])) {
        $extBanner = pathinfo($_FILES['school_banner']['name'], PATHINFO_EXTENSION);
        $school_banner = time() . ".png" . $extBanner;
        move_uploaded_file($_FILES['school_banner']['tmp_name'], $uploadDir . $school_banner);
    }

    // simpan ke database
    $query = "INSERT INTO abouts (school_name, school_logo, school_banner, school_tagline, school_description, since, alamat) 
              VALUES ('$school_name', '$school_logo', '$school_banner', '$school_tagline', '$school_description', '$since', '$alamat')";

    if (mysqli_query($connect, $query)) {
        echo "
            <script>
                alert('Data sekolah berhasil ditambahkan!');
                window.location.href='../../pages/abouts/index.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Gagal menambahkan data sekolah!');
                window.location.href='../../pages/abouts/create.php';
            </script>
        ";
    }
}
?>
