<?php
include '../../app.php';
include './show.php';

// mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
if (isset($_POST['tombol'])) {
    // escapeString : untuk menghindari inputan anomali dari user
    $school_name = escapeString($_POST['school_name']);
    $school_tagline = escapeString($_POST['school_tagline']);
    $school_description = escapeString($_POST['school_description']);
    $since = escapeString($_POST['since']);
    $alamat = escapeString($_POST['alamat']);


    $storages = "../../../storages/abouts/";

    // default pakai data lama
    $logoNew   = $abouts->school_logo;

    // === Upload Logo Sekolah ===
    // === Upload Logo Sekolah (convert ke PNG) ===
    if (!empty($_FILES['school_logo']['tmp_name'])) {
        $logoOld = $_FILES['school_logo']['tmp_name'];
        $logoNew = time() . "_logo.png";

        // hapus logo lama kalau ada
        if (!empty($abouts->school_logo) && file_exists($storages . $abouts->school_logo)) {
            unlink($storages . $abouts->school_logo);
        }

        $imageInfo = getimagesize($logoOld);
        $mime = $imageInfo['mime'];

        if ($mime == 'image/jpeg') {
            $image = imagecreatefromjpeg($logoOld);
        } elseif ($mime == 'image/png') {
            $image = imagecreatefrompng($logoOld);
        } elseif ($mime == 'image/gif') {
            $image = imagecreatefromgif($logoOld);
        } else {
            die("Format file tidak didukung!");
        }

        imagepng($image, $storages . $logoNew); // simpan sebagai PNG
        imagedestroy($image);
    }

    // === Upload Banner Sekolah (convert ke PNG) ===
    if (!empty($_FILES['school_banner']['tmp_name'])) {
        $bannerOld = $_FILES['school_banner']['tmp_name'];
        $bannerNew = time() . "_banner.png";

        // hapus banner lama kalau ada
        if (!empty($abouts->school_banner) && file_exists($storages . $abouts->school_banner)) {
            unlink($storages . $abouts->school_banner);
        }

        $imageInfo = getimagesize($bannerOld);
        $mime = $imageInfo['mime'];

        if ($mime == 'image/jpeg') {
            $image = imagecreatefromjpeg($bannerOld);
        } elseif ($mime == 'image/png') {
            $image = imagecreatefrompng($bannerOld);
        } elseif ($mime == 'image/gif') {
            $image = imagecreatefromgif($bannerOld);
        } else {
            die("Format file tidak didukung!");
        }

        imagepng($image, $storages . $bannerNew); // simpan sebagai PNG
        imagedestroy($image);
    }




    $qUpdate = "UPDATE abouts SET school_name='$school_name', school_tagline='$school_tagline', school_description='$school_description', since='$since', alamat='$alamat', school_logo='$logoNew', school_banner='$bannerNew' WHERE id='$abouts->id'";


    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
                    <script>
                        alert('Data Berhasil Diubah');
                        window.location.href = '../../pages/abouts/index.php';
                    </script>}
                ";
    } else {
        echo "
                    <script>
                        alert('Data Gagal Diubah');
                        window.location.href = '../../pages/abouts/edit.php';
                    </script>}
                ";
    }
}
