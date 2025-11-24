<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">

                <div class="row justify-content-center">
                    <div class="col-lg-10">

                        <!-- Card Form -->
                        <div class="card shadow-sm border-0 rounded-3">
                            <div class="card-header bg-primary">
                                <h5 class="mb-0 text-white"><i class="bi bi-book me-2"></i> Tambah Data Jurusan</h5>
                            </div>
                            <div class="card-body p-4">
                                <form action="../../actions/major/store.php" method="POST" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label for="imageInput" class="form-label">Gambar Jurusan</label>
                                        <input type="file" class="form-control" id="imageInput" name="majors_image" placeholder="Masukkan gambar jurusan" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="nameInput" class="form-label">Nama Jurusan</label>
                                        <input type="text" class="form-control" id="nameInput" name="majors_name" placeholder="Masukkan Nama Jurusan" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="nameInput" class="form-label">Kepala Jurusan</label>
                                        <input type="text" class="form-control" id="nameInput" name="head" placeholder="Masukkan Kepala Jurusan" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="descInput" class="form-label">Deskripsi Jurusan</label>
                                        <textarea class="form-control" id="descInput" name="major_description" rows="4" placeholder="Masukkan Deskripsi Jurusan" required></textarea>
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
