<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>

<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <h1 class="mt-4">Jurusan</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Ubah Data Jurusan</li>
                </ol>
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white d-flex align-items-center">
                        <i class="bi bi-book me-2"></i>
                        <strong>Edit Jurusan</strong>
                    </div>
                    <div class="card-body">
                        <?php
                        include '../../actions/major/show.php';
                        ?>
                        <form action="../../actions/major/update.php?id=<?= $major->id ?>" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="imageinput" class="form-label">Gambar Jurusan</label><br>
                                <img src="../../../storages/majors/<?= $major->majors_image ?>"
                                    width="180" height="180"
                                    class="rounded shadow-sm mb-3"
                                    alt="image">
                                <input type="file" class="form-control" id="imageinput" name="majors_image">
                            </div>
                            <div class="mb-3">
                                <label for="nameinput" class="form-label">Nama Jurusan</label>
                                <input type="text" class="form-control" id="nameinput" name="majors_name"
                                    placeholder="Masukkan Nama Jurusan"
                                    value="<?= $major->majors_name ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="nameinput" class="form-label">Nama Kepala Jurusan</label>
                                <input type="text" class="form-control" id="nameinput" name="head"
                                    placeholder="Masukkan Nama Jurusan"
                                    value="<?= $major->head?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="descriptioninput" class="form-label">Deskripsi</label>
                                <textarea name="major_description" id="descriptioninput"
                                    class="form-control" placeholder="Masukkan Deskripsi Jurusan" rows="7"><?= $major->major_description ?></textarea>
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