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
                                <h5 class="mb-0 text-white"><i class="bi bi-building me-2"></i> Tambah Data Sekolah</h5>
                            </div>
                            <div class="card-body p-4">

                                <form action="../../actions/abouts/store.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>

                                    <!-- Nama & Tagline -->
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="school_name" class="form-label">Nama Sekolah</label>
                                            <input type="text" class="form-control" id="school_name" name="school_name" placeholder="Masukkan nama sekolah" required>
                                            <div class="invalid-feedback">Nama sekolah wajib diisi.</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="school_tagline" class="form-label">Tagline</label>
                                            <input type="text" class="form-control" id="school_tagline" name="school_tagline" placeholder="Masukkan tagline sekolah">
                                        </div>
                                    </div>

                                    <!-- Logo & Banner -->
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="school_logo" class="form-label">Logo Sekolah</label>
                                            <input type="file" class="form-control" id="school_logo" name="school_logo" accept="image/*" required>
                                            <div class="form-text">Upload logo (png/jpg).</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="school_banner" class="form-label">Banner Sekolah</label>
                                            <input type="file" class="form-control" id="school_banner" name="school_banner" accept="image/*">
                                            <div class="form-text">Upload banner (opsional).</div>
                                        </div>
                                    </div>

                                    <!-- Deskripsi -->
                                    <div class="mb-3">
                                        <label for="school_description" class="form-label">Deskripsi</label>
                                        <textarea class="form-control" id="school_description" name="school_description" rows="4" placeholder="Tuliskan deskripsi sekolah"></textarea>
                                    </div>

                                    <!-- Sejak & Alamat -->
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label for="sinceinput" class="form-label">Sejak</label>
                                            <input type="date" class="form-control" id="sinceinput" name="since" placeholder="Tahun berdiri" required>
                                        </div>
                                        <div class="col-md-8">
                                            <label for="alamat" class="form-label">Alamat</label>
                                            <input type="text" class="form-control" id="alamat" name="alamat" placeholder="Alamat lengkap sekolah">
                                        </div>
                                    </div>

                                    <!-- Tombol -->
                                    <div class="d-flex justify-content-end">
                                        <a href="index.php" class="btn btn-secondary me-2">
                                            <i class="bi bi-arrow-left-circle me-1"></i> Batal
                                        </a>
                                        <button type="submit" name="save" class="btn btn-primary">
                                            <i class="bi bi-save2 me-1"></i> Simpan
                                        </button>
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

<style>
    main {
        margin-top: 120px;
        /* agar tidak ketutup navbar */
        margin-left: 250px;
        /* agar tidak ketutup sidebar (jika sidebar lebarnya 250px) */
        padding: 20px;
    }

    html,
    body {
        height: 100%;
        overflow-x: hidden;
        /* hilangkan scroll horizontal */
    }
</style>