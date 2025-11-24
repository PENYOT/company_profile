<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';

// ambil data school

$id = $_GET['id'];
$query = mysqli_query($connect, "SELECT * FROM blogs WHERE id='$id'");
$blogs = mysqli_fetch_object($query);
?>

<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <!-- <div class="container-fluid px-3"> -->
                <h1 class="mt-4">Berita Sekolah</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Berita Sekolah</li>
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
                                    <img src="../../../storages/blogs/<?= $blogs->image ?>"
                                        class="img-fluid rounded-circle shadow-sm mb-3"
                                        style="max-width: 150px;"
                                        alt="Logo Sekolah">
                                    <h5 class="fw-bold mt-2"><?= $blogs->tittle ?></h5>
                                    <p class="text-muted fst-italic">"<?= $blogs->author ?>"</p>
                                </div>
                            </div>

                            <!-- Kolom kanan: detail -->
                            <div class="col-md-12">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <b>Judul Berita Sekolah : </b> <?= $blogs->tittle?>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Pengarang : </b> <?= $blogs->author ?>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Tanggal : </b> <?= $blogs->date ?>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Waktu memperbarui : </b> <?= $blogs->update_at ?>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Deskripsi : </b> <?= $blogs->content ?>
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