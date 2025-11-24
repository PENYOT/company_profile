<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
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
                                <h5 class="mb-0 text-white"><i class="bi bi-building me-2"></i> Tambah Data Berita Sekolah</h5>
                            </div>
                            <div class="card-body p-4">

                                <form action="../../actions/blogs/store.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>

                                    <!-- Nama & Tagline -->
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="school_tittle" class="form-label">Judul Berita</label>
                                            <input type="text" class="form-control" id="school_tittle" name="tittle" placeholder="Masukkan berita sekolah" required>
                                            <div class="invalid-feedback">Berita sekolah wajib diisi.</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="blogs_author" class="form-label">Pengarang</label>
                                            <input type="author" class="form-control" id="blogs_author" name="author" placeholder="Masukkan Pengarang Berita Sekolah" required>
                                        </div>
                                    </div>

                                    <!-- Gambar -->
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="school_image" class="form-label">Foto Berita</label>
                                            <input type="file" class="form-control" id="school_image" name="image" accept="image/*" required>
                                            <div class="form-text">Upload Gambar (png/jpg).</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="school_date" class="form-label">Tanggal</label>
                                            <input type="date" class="form-control" id="school_date" name="date" placeholder="Masukkan Tanggal Berita Sekolah" required>
                                        </div>
                                    </div>
<!-- 
                                    <div class="col-md-6">
                                        <label for="school_date" class="form-label">Update</label>
                                        <input type="text" class="form-control" id="school_date" name="update_at" placeholder="Masukkan Tanggal Berita Sekolah" >
                                    </div> -->

                                    <!-- Deskripsi -->
                                    <div class="mb-3">
                                        <label for="school_content" class="form-label">Deskripsi</label>
                                        <textarea class="form-control" id="school_content" name="content" rows="4" placeholder="Tuliskan deskripsi sekolah"></textarea>
                                    </div>

                                    <!-- Tombol -->
                                    <div class="d-flex justify-content-end">
                                        <a href="index.php" class="btn btn-secondary me-2">
                                            <i class="bi bi-arrow-left-circle me-1"></i> Batal
                                        </a>
                                        <button type="submit" name="tombol" class="btn btn-primary">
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