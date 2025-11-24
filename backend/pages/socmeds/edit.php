<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <h1 class="mt-4">Socmeds</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Ubah Data Socmeds</li>
                </ol>
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white d-flex align-items-center">
                        <i class="fas fa-school me-2"></i>
                        <strong>Socmeds Sekolah</strong>
                    </div>
                    <div class="card-body">
                        <?php
                        include '../../actions/socmeds/show.php';
                        ?>
                        <form action="../../actions/socmeds/update.php?id=<?= $socmeds->id ?>" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">

                                <label for="iconinput" class="form-label">Icon</label><br>
                                <input type="text" class="form-control" id="iconinput" name="icon" placeholder="Masukkan Icon" value="<?= $socmeds->icon ?>">
                            </div>
                            <div class="mb-3">
                                <label for="linkinput" class="form-label">Nama Sosial Media</label>
                                <input type="text" class="form-control" id="linkinput" name="tittle" placeholder="Masukkan Nama Socmeds Anda" value="<?= $socmeds->tittle ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="linkinput" class="form-label">Link</label>
                                <input type="url" class="form-control" id="linkinput" name="link_url" placeholder="Masukkan Link Socmeds Anda" value="<?= $socmeds->link_url ?>" required>
                            </div>
                            <div class="d-flex justify-content-end">
                                <a href="index.php" class="btn btn-secondary me-2">Batal</a>
                                <button type="submit" name="tombol" class="btn btn-primary">Simpan</button>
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