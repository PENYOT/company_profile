<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <h1 class="mt-4">Galeri</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Ubah Data Galeri</li>
                </ol>
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white d-flex align-items-center">
                        <i class="fas fa-school me-2"></i>
                        <strong>Edit Galeri</strong>
                    </div>
                    <div class="card-body">
                        <?php
                        include '../../actions/galeri/show.php';
                        ?>
                        <form action="../../actions/galeri/update.php?id=<?= $galeri->id ?>" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="imageinput" class="form-label">Gambar</label><br>
                                <img src="../../../storages/galeri/<?= $galeri->image ?>" width="180" height="180" alt="image"><br>
                                
                                <input type="file" class="form-control" id="imageinput" name="image">
                            </div>
                            <div class="mb-3">
                                <label for="titleinput" class="form-label">Judul</label>
                                <input type="text" class="form-control" id="titleinput" name="tittle" placeholder="Masukkan judul" value="<?= $galeri->tittle ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="authorinput" class="form-label">Penggarang</label>
                                <input type="text" class="form-control" id="authorinput" name="author" placeholder="Masukkan Nama Penggarang" value="<?= $galeri->author ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="titleinput" class="form-label">Tanggal</label>
                                <input type="text" class="form-control" id="titleinput" name="date" placeholder="Masukkan tanggal" value="<?= $galeri->date ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="descriptioninput" class="form-label">Description</label>
                                <textarea name="description" id="descriptioninput" class="form-control"
                                    placeholder="Masukkan deskripsi Extra" rows="5"><?= $galeri->description ?></textarea>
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