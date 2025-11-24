<?php
include '../../app.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Periksa status login
if (!isset($_SESSION['email'])) {
    // Jika belum login, redirect
    echo "
        <script>
            alert('anda harus login dahulu');
            window.location.href = '../auth/login1.php';
        </script>
    "; 
    exit; // PENTING: Hentikan eksekusi script setelah redirect
}
?>


<!doctype html>
<html lang="en">

<head>

  <?php
  $qabouts = "SELECT * FROM abouts";
  $result = mysqli_query($connect, $qabouts) or die(mysqli_error($connect));
  while ($item = $result->fetch_object()):
  ?>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SMKN TEMBARAK</title>
    <link rel="icon" type="image/png" href="../../../storages/abouts/<?= $item->school_logo ?>" />
    <link rel="stylesheet" href="../../template/assets/css/styles.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tabler-icons@1.54.0/iconfont/tabler-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

  <?php
  endwhile;
  ?>

</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">

  </div>