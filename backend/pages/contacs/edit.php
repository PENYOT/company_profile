<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <h1 class="mt-4">Contacs</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Ubah Data Contacs</li>
                </ol>
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white d-flex align-items-center">
                        <i class="fas fa-school me-2"></i>
                        <strong>Edit Contacs</strong>
                    </div>
                    <div class="card-body">
                        <?php
                        include '../../actions/contacs/show.php';
                        ?>
                        <form action="../../actions/contacs/update.php?id=<?= $contacs->id ?>" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="iconinput" class="form-label">Icon</label><br>
                                <input type="text" class="form-control" id="iconinput" name="image" placeholder="Masukkan Icon" value="<?= $contacs->icon ?>">
                            </div>
                            <div class="mb-3">
                                <label for="contactinput" class="form-label">Kontak</label>
                                <input type="text" class="form-control" id="contactinput" name="contact" placeholder="Masukkan Kontak" value="<?= $contacs->contact ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="emailinput" class="form-label">Email</label>
                                <input type="email" class="form-control" id="emailinput" name="email" placeholder="Masukkan email" value="<?= $contacs->email ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="linkinput" class="form-label">Tautan</label>
                                <input type="url" class="form-control" id="linkinput" name="link_url" placeholder="Masukkan Tautan" value="<?= $contacs->link_url ?>" required>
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
        margin-top: 60px;
        /* agar tidak ketutup navbar */
        margin-left: 180px;
        /* agar tidak ketutup sidebar (jika sidebar lebarnya 250px) */
        padding: 70px;
    }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>