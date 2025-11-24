<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>

<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <h1 class="mt-4">Testimonials</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Ubah Data Testimonial</li>
                </ol>
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white d-flex align-items-center">
                        <i class="bi bi-chat-square-quote me-2"></i>
                        <strong>Testimonial</strong>
                    </div>
                    <div class="card-body">
                        <?php
                        include '../../actions/testimonials/show.php';
                        ?>
                        <form action="../../actions/testimonials/update.php?id=<?= $testimonial->id ?>" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label d-block">Foto Testimonial</label>
                                <img src="../../../storages/testimonials/<?= $testimonial->image ?>"
                                    class="img-thumbnail mb-2" width="180" height="180" alt="foto">
                                <input type="file" class="form-control" name="image">
                            </div>
                            <div class="mb-3">
                                <label for="nameinput" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="nameinput" name="name"
                                    placeholder="Masukkan nama" value="<?= $testimonial->name ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="ratinginput" class="form-label">Status / Jabatan</label>
                                <select class="form-select" id="ratinginput" name="status"
                                    placeholder="Masukkan status atau jabatan" >
                                    <option value=""><?= $testimonial->status ?></option>
                                    <option value="GURU">GURU</option>
                                    <option value="ORANG TUA SISWA">ORANG TUA SISWA</option>
                                    <option value="ALUMNI">ALUMNI</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="ratinginput" class="form-label">Rating</label>
                                <input type="number" min="1" max="5" class="form-control" id="ratinginput" name="rating"
                                    placeholder="Masukkan rating 1-5" value="<?= $testimonial->rating ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="messageinput" class="form-label">Pesan</label>
                                <textarea class="form-control" id="messageinput" name="message" rows="3" required><?= $testimonial->message ?></textarea>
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