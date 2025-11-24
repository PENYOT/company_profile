<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';

// ambil data school

$id = $_GET['id'];
$query = mysqli_query($connect, "SELECT * FROM abouts WHERE id='$id'");
$school = mysqli_fetch_object($query);
?>

<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <!-- <div class="container-fluid px-3"> -->
                <h1 class="mt-4">Detail Sekolah</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Detail Sekolah</li>
                </ol>

                <div class="card shadow-lg border-0 mb-4">
                    <div class="card-header bg-primary text-white d-flex align-items-center">
                        <i class="fas fa-school me-2"></i>
                        <strong>Profil Sekolah</strong>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <!-- Kolom kiri: logo -->
                            <div class="col-md-6 text-center">
                                <div class="p-3 border rounded bg-light">
                                    <img src="../../../storages/abouts/<?= $school->school_logo ?>"
                                        class="img-fluid rounded-circle shadow-sm mb-3"
                                        style="max-width: 150px;"
                                        alt="Logo Sekolah">
                                    <h5 class="fw-bold mt-2"><?= $school->school_name ?></h5>
                                    <p class="text-muted fst-italic">"<?= $school->school_tagline ?>"</p>
                                </div>
                            </div><br>
                            <div class="col-md-6 text-center">
                                <div class="p-3 border rounded bg-light">
                                    <img src="../../../storages/abouts/<?= $school->school_banner ?>"
                                        class="img-fluid rounded-circle shadow-sm mb-3"
                                        style="max-width: 150px;"
                                        alt="banner Sekolah">
                                    <h5 class="fw-bold mt-2"><?= $school->school_name ?></h5>
                                    <p class="text-muted fst-italic">"<?= $school->school_tagline ?>"</p>
                                </div>
                            </div>

                            <!-- Kolom kanan: detail -->
                            <div class="col-md-12">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <b>Nama Sekolah : </b> <?= $school->school_name ?>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Tagline : </b> <?= $school->school_tagline ?>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Tahun : </b> <?= $school->since ?>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Alamat : </b> <?= $school->alamat ?>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Deskripsi :</b> <?= $school->school_description ?>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-end">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<style>
    main {
        margin-top: 120px;
        /* agar tidak ketutup navbar */
        margin-left: 250px;
        /* agar tidak ketutup sidebar (jika sidebar lebarnya 250px) */
        padding: 20px;
    }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>