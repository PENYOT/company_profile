<?php

    if(!isset($_GET['id'])){
        echo "
            <script>
                alert('Tidak bisa memilih ID ini');
                window.location.href = '../../pages/abouts/index.php';
            </script>
        ";
    }

    $id = $_GET['id'];

    $qSelect = "SELECT * FROM galleries WHERE id = '$id'";
    $result = mysqli_query($connect,$qSelect) or die (mysqli_error($connect));

    $galeri = $result->fetch_object();
    if(!$galeri){
        echo "data tidak ditemukan";
    }

?>