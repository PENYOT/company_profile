<?php
$connect = mysqli_connect("localhost", "root", "", "company_smk");
if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
