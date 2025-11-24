<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <h1 class="mt-4">Pengumuman</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Detail Pengumuman</li>
                </ol>
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white d-flex align-items-center">
                        <i class="fas fa-school me-2"></i>
                        <strong>Detail Pengumuman Sekolah</strong>
                    </div>
                    <div class="card-body">
                        <?php
                        include '../../actions/pengumuman/show.php';
                        ?>
                        <form>
                            <div class="col-md-6 text-center">
                                <div class="p-4 border rounded bg-light">
                                    <img src="../../../storages/pengumuman/<?= $announcement->announcements_image ?>"
                                        class="img-fluid rounded-circle shadow-sm mb-2"
                                        style="max-width: 200px;"
                                        alt="Logo Sekolah">
                                    <h4 class="fw-bold mt-2"><?= $announcement->announcements_tittle ?></h4>
                                    <p class=" fst-italic">"<?= $announcement->date ?>"</p>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="tittleinput" class="form-label">Judul</label>
                                <input type="text" class="form-control" value="<?= $announcement->announcements_tittle ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="dateinput" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" value="<?= $announcement->date ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="deskriptioninput" class="form-label">Deskripsi</label>
                                <input type="text" class="form-control" value="<?= $announcement->announcements_description ?>" disabled>
                            </div>
                            <div class="d-flex justify-content-end">
                                <a href="index.php" class="btn btn-secondary me-2">Kembali</a>
                            </div>
                        </form>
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