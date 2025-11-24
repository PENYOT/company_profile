<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';

?>

<style>
    main {
        margin-top: 70px;
        /* agar tidak ketutup navbar */
        margin-left: 250px;
        /* agar tidak ketutup sidebar (jika sidebar lebarnya 250px) */
        padding: 20px;
    }
</style>

<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <h1 class="h3 mb-2">Tentang Sekolah</h1>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="../dashboard/index.php">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Ubah Data Tentang Sekolah</li>
                </ol><br><br>

                <div class="row justify-content-center">
                    <div class="col-lg-10 col-xl-12"> <!-- Biar form tidak full melebar -->
                        <div class="card shadow-lg border-0  rounded-0 mb-5">
                            <div class="card-header bg-primary text-white d-flex align-items-center">
                                <i class="fas fa-pen me-2"></i>
                                <span>Form Ubah Tentang Sekolah</span>
                            </div>
                            <div class="card-body p-4">
                                <?php include '../../actions/abouts/show.php'; ?>

                                <form action="../../actions/abouts/update.php?id=<?= $abouts->id ?>" method="POST" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label for="nameinput" class="form-label">Nama Sekolah</label>
                                        <input type="text" class="form-control" id="nameinput" name="school_name"
                                            placeholder="Masukkan nama sekolah" value="<?= $abouts->school_name ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="taglineinput" class="form-label">Tagline</label>
                                        <input type="text" class="form-control" id="taglineinput" name="school_tagline"
                                            placeholder="Masukkan tagline" value="<?= $abouts->school_tagline ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label for="sinceinput" class="form-label">Tahun Berdiri</label>
                                        <input type="text" class="form-control" id="sinceinput" name="since"
                                            placeholder="Contoh: 1995" value="<?= $abouts->since ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label for="alamatinput" class="form-label">Alamat</label>
                                        <textarea name="alamat" id="alamatinput" class="form-control"
                                            placeholder="Masukkan alamat sekolah" rows="3"><?= $abouts->alamat ?></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label for="descriptioninput" class="form-label">Description</label>
                                        <textarea name="school_description" id="descriptioninput" class="form-control"
                                            placeholder="Masukkan description sekolah" rows="5"><?= $abouts->school_description ?></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label d-block">Logo Sekolah</label>
                                        <img src="../../../storages/abouts/<?= $abouts->school_logo ?>"
                                            class="img-thumbnail mb-2" width="180" height="180" alt="logo">
                                        <input type="file" class="form-control" name="school_logo">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label d-block">Banner Sekolah</label>
                                        <img src="../../../storages/abouts/<?= $abouts->school_banner ?>"
                                            class="img-thumbnail mb-2" width="180" height="180" alt="banner">
                                        <input type="file" class="form-control" name="school_banner">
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
        </div>
    </div>

</main>





<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>