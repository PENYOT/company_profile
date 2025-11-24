<?php
    $host = "localhost";
    $username = "root";
    $password = "";
    $dbName = "company_smk";

    // membuat koneksi ke database
    $connect = mysqli_connect($host, $username, $password, $dbName);

    // cek apakah koneksi berhasil 
    if (!$connect) {
        echo "Database gagal tersambung";
    }
?>


