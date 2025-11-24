<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>

<main>
    <div class="row justify-content-center">
        <div class="col-lg-11 col-xl-10">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <h1 class="mt-4">Testimonials</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Tambah Testimonial</li>
                </ol>
                <div class="card mb-4">
                    <div class="card-header bg-primary">
                        <h5 class="mb-0 text-white"><i class="bi bi-chat-quote me-2"></i> Tambah Data Testimonial</h5>
                    </div>
                    <div class="card-body">
                        <form action="../../actions/testimonials/store.php" method="POST" enctype="multipart/form-data">
                            <!-- Upload Foto -->
                            <div class="mb-3">
                                <label for="imageinput" class="form-label">Foto</label>
                                <input type="file" class="form-control" id="imageinput" name="image" required>
                            </div>

                            <!-- Nama -->
                            <div class="mb-3">
                                <label for="nameinput" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="nameinput" name="name" placeholder="Masukkan nama" required>
                            </div>

                            <!-- Rating -->
                            <div class="mb-3">
                                <label for="ratinginput" class="form-label">Rating</label>
                                <select class="form-select" id="ratinginput" name="rating" required>
                                    <option value="">-- Pilih Rating --</option>
                                    <option value="1">1 Bintang</option>
                                    <option value="2">2 Bintang</option>
                                    <option value="3">3 Bintang</option>
                                    <option value="4">4 Bintang</option>
                                    <option value="5">5 Bintang</option>
                                </select>
                            </div>

                            <!-- Status -->
                            <div class="mb-3">
                                <label for="statusinput" class="form-label">Status</label>
                                <select class="form-select" id="statusinput" name="status" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="active">ALUMNI SMKN TEMBARAK</option>
                                    <option value="active">GURU</option>
                                    <option value="inactive">ORANG TUA SISWA</option>
                                </select>
                            </div>

                            <!-- Pesan -->
                            <div class="mb-3">
                                <label for="messageinput" class="form-label">Pesan</label>
                                <textarea class="form-control" name="message" id="messageinput" placeholder="Masukkan pesan testimoni" rows="4" required></textarea>
                            </div>

                            <!-- Tombol -->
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
        /* agar tidak ketutup sidebar */
        padding: 50px;
    }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>