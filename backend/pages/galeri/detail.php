<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';

// ambil data kepsekcurricular
// ambil data kepsekcurricular 
$id = $_GET['id']; 
$query = mysqli_query($connect, "SELECT * FROM galleries WHERE id='$id'"); 
$galeri = mysqli_fetch_object($query);
?>


<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <h1 class="mt-4">Galeri</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Detail Galeri</li>
                </ol>

                <div class="card shadow-lg border-0 mb-4">
                    <div class="card-header bg-primary text-white d-flex align-items-center">
                        <i class="fas fa-image me-2"></i>
                        <strong>Detail Galeri</strong>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <!-- Kolom kiri: gambar -->
                            <div class="col-md-6 text-center">
                                <div class="p-3 border rounded bg-light">
                                    <img src="../../../storages/galeri/<?= $galeri->image ?>"
                                        class="img-fluid rounded shadow-sm mb-3"
                                        style="max-width: 300px;"
                                        alt="Foto Galeri">
                                    <h5 class="fw-bold mt-2"><?= $galeri->tittle ?></h5>
                                </div>
                            </div>

                            <!-- Kolom kanan: detail -->
                            <div class="col-md-12">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <b>Judul : </b> <?= $galeri->tittle ?>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Penulis : </b> <?= $galeri->author ?>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Tanggal : </b> <?= date('d F Y', strtotime($galeri->date)) ?>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Deskripsi : </b> <?= $galeri->description ?>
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
        /* agar tidak ketutup sidebar */
        padding: 20px;
    }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>