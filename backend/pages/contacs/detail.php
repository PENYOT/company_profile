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
                    <li class="breadcrumb-item active">Detail Contacs</li>
                </ol>
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center">
                        <i class="fas fa-plus me-1"></i>
                        Form Detail Contacs
                    </div>
                    <div class="card-body">
                        <?php
                        include '../../actions/contacs/show.php';
                        ?>
                        <form>
                            <div class="col-md-6 text-center">
                                <div class="p-4 border rounded bg-light">
                                    <img src="../../../storages/contact/<?= $contacs->image ?>"
                                        class="img-fluid rounded-circle shadow-sm mb-2"
                                        style="max-width: 200px;"
                                        alt="Logo Sekolah">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="nameinput" class="form-label">kontak</label>
                                <input type="text" class="form-control" value="<?= $contacs->contact ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="emailinput" class="form-label">Email</label>
                                <input type="email" class="form-control" value="<?= $contacs->email ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="linkinput" class="form-label">Tautan</label>
                                <input type="text" class="form-control" value="<?= $contacs->link_url ?>" disabled>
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
        margin-top: 100px;
        /* agar tidak ketutup navbar */
        margin-left: 130px;
        /* agar tidak ketutup sidebar (jika sidebar lebarnya 250px) */
        padding: 50px;
    }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>