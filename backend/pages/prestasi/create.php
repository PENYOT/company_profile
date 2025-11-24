<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="row justify-content-center">
        <div class="col-lg-11 col-xl-10">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <h1 class="mt-4">Prestasi</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Tambah Prestasi sekolah</li>
                </ol>
                <div class="card mb-4">
                    <div class="card-header bg-primary ">
                        <h5 class="mb-0 text-white"><i class="bi bi-building me-2"></i> Tambah Data Prestasi</h5>
                    </div>
                    <div class="card-body">
                        <form action="../../actions/prestasi/store.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="imageinput" class="form-label">Gambar</label>
                                <input type="file" class="form-control" id="imageinput" name="image" placeholder="Masukkan Gambar" required>
                            </div>
                            <div class="mb-3">
                                <label for="authorinput" class="form-label">Pengarang</label>
                                <input type="text" class="form-control" id="authorinput" name="author" placeholder="Masukkan nama pengarang" required>
                            </div>
                            <div class="mb-3">
                                <label for="titleinput" class="form-label">Judul</label>
                                <input type="text" class="form-control" id="titleinput" name="tittle" placeholder="Masukkan judul" required>
                            </div>
                            <div class="mb-3">
                                <label for="dateinput" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" id="dateinput" name="date" placeholder="Masukkan Tanggal" required>
                            </div>
                            <div class="mb-3">
                                <label for="descriptioninput" class="form-label">Deskripsi</label>
                                <textarea type="text" class="form-control" name="description" id="descriptioninput" placeholder="asukkan Deskripsi"></textarea>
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