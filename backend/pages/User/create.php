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
                                <h5 class="mb-0 text-white">
                                    <i class="bi bi-person-plus-fill me-2"></i> Tambah Data User
                                </h5>
                            </div>
                            <div class="card-body p-4">
                                <!-- ✅ FORM -->
                                <form action="../../actions/user/store.php" method="POST" enctype="multipart/form-data">
                                    <!-- Nama -->
                                    <div class="mb-3">
                                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama lengkap" required>
                                    </div>

                                    <!-- Email -->
                                    <div class="mb-3">
                                        <label for="email" class="form-label fw-semibold">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan alamat email" required>
                                    </div>

                                    <!-- Password -->
                                    <div class="mb-3">
                                        <label for="password" class="form-label fw-semibold">Password</label>
                                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                                    </div>

                                    <!-- Role -->
                                    <div class="mb-3">
                                        <label for="role" class="form-label fw-semibold">Role</label>
                                        <select name="role" id="role" class="form-select">
                                            <option value="staff" selected>Staff</option>
                                            <option value="admin">Admin</option>
                                        </select>
                                    </div>

                                    <!-- Foto -->
                                    <div class="mb-4">
                                        <label for="image" class="form-label fw-semibold">Foto Profil</label>
                                        <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                                        <div class="form-text text-muted">Upload gambar dengan format .jpg atau .png</div>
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
                        <!-- /Card -->
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>

<style>
    main {
        margin-top: 120px;
        margin-left: 250px;
        padding: 20px;
    }

    .card-header {
        border-radius: 8px 8px 0 0 !important;
    }

    .form-label {
        color: #333;
    }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>