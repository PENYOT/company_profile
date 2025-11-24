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
                            <div class="card-header bg-primary ">
                                <h5 class="mb-0 text-white"><i class="bi bi-building me-2"></i> Tambah Data Guru</h5>
                            </div>
                            <div class="card-body p-4">
                                <form action="../../actions/guru/store.php" method="POST" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label for="iconinput" class="form-label">Foto</label>
                                        <input type="file" class="form-control" id="iconinput" name="teachers_photo" placeholder="Masukkan foto" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="jobinput" class="form-label">Nama</label>
                                        <input type="text" class="form-control" id="jobinput" name="teachers_name" placeholder="Masukkan Nama Guru" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="jobinput" class="form-label">Mata Pelajaran</label>
                                        <input type="text" class="form-control" id="jobinput" name="teachers_major" placeholder="Masukkan Mapel Guru" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="jkinput" class="form-label">Jenis Kelamin</label>
                                        <select class="form-select" id="jkinput" name="jk" required>
                                            <option value="" selected disabled>Pilih kategori</option>
                                            <option >Laki - Laki</option>
                                            <option >Perempuan</option>
                                        </select>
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