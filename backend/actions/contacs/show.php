<?php

    if(!isset($_GET['id'])){
        echo "
            <script>
                alert('Tidak bisa memilih ID ini');
                window.location.href = '../../pages/contacs/index.php';
            </script>
        ";
    }

    $id = $_GET['id'];

    $qSelect = "SELECT * FROM contacts WHERE id = '$id'";
    $result = mysqli_query($connect,$qSelect) or die (mysqli_error($connect));

    $contacs = $result->fetch_object();
    if(!$contacs){
        echo "data tidak ditemukan";
    }

?>