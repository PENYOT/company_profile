<?php

    if(!isset($_GET['id'])){
        echo "
            <script>
                alert('Tidak bisa memilih ID ini');
                window.location.href = '../../pages/extra/index.php';
            </script>
        ";
    }

    $id = $_GET['id'];

    $qSelect = "SELECT * FROM extracurriculars WHERE id = '$id'";
    $result = mysqli_query($connect,$qSelect) or die (mysqli_error($connect));

    $extra = $result->fetch_object();
    if(!$extra){
        echo "data tidak ditemukan";
    }

?>