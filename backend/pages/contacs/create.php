<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="row justify-content-center">
        <div class="col-lg-11 col-xl-10">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <h1 class="mt-4">Contact</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Tambah Contact</li>
                </ol>
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center">
                        <i class="fas fa-plus me-1"></i>
                        Form Tambah Contact
                    </div>
                    <div class="card-body">
                        <form action="../../actions/contacs/store.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="iconinput" class="form-label">Icon</label>
                                <input type="text" class="form-control" id="iconinput" name="icon" placeholder="Masukkan Icon" required>
                            </div>
                            <div class="mb-3">
                                <label for="contactinput" class="form-label">kontak</label>
                                <input type="text" class="form-control" id="contactinput" name="contact" placeholder="Masukkan kontak" required>
                            </div>
                            <div class="mb-3">
                                <label for="emailinput" class="form-label">Email</label>
                                <input type="email" class="form-control" id="emailinput" name="email" placeholder="Masukkan email" required>
                            </div>
                            <div class="mb-3">
                                <label for="linkinput" class="form-label">Tautan</label>
                                <input type="url" class="form-control" id="linkinput" name="link_url" placeholder="Masukkan link" required>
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