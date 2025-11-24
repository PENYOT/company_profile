<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';

// --- CEK ID VALID ---
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div class='alert alert-danger text-center mt-5'>ID user tidak ditemukan.</div>";
    exit;
}

$id = intval($_GET['id']); // pastikan integer agar aman

// --- QUERY CEK DATA USER ---
$qUser = mysqli_query($connect, "SELECT * FROM users WHERE id='$id' LIMIT 1");

if (!$qUser || mysqli_num_rows($qUser) === 0) {
    echo "<div class='alert alert-warning text-center mt-5'>Data user tidak ditemukan.</div>";
    exit;
}

$user = mysqli_fetch_assoc($qUser);
?>

<main>
    <div class="container-fluid mt-4">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-primary text-white d-flex align-items-center">
                <i class="fas fa-user-edit me-2"></i>
                <strong>Edit Data User</strong>
            </div>

            <div class="card-body p-4">
                <form action="../../actions/user/update.php?id=<?= $user['id'] ?>" method="POST" enctype="multipart/form-data">

                    <!-- NAMA -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control" id="name" name="name"
                            value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>

                    <!-- EMAIL -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Kosongkan jika tidak ingin mengganti password">
                        <small class="text-muted">Biarkan kosong jika tidak ingin diubah.</small>
                    </div>

                    <!-- ROLE -->
                    <div class="mb-3">
                        <label for="role" class="form-label fw-semibold">Peran</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="staff" <?= $user['role'] === 'staff' ? 'selected' : '' ?>>Staff</option>
                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>

                    <!-- FOTO PROFIL -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold d-block">Foto Profil</label>
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <?php if (!empty($user['image'])): ?>
                                <img src="../../../storages/user/<?= htmlspecialchars($user['image']) ?>"
                                    alt="Foto Profil"
                                    class="img-thumbnail rounded-circle shadow"
                                    style="width: 120px; height: 120px; object-fit: cover;">
                            <?php else: ?>
                                <img src="../../../storages/user/default.jpg"
                                    alt="Default Foto"
                                    class="img-thumbnail rounded-circle shadow"
                                    style="width: 120px; height: 120px; object-fit: cover;">
                            <?php endif; ?>
                            <div>
                                <input type="file" class="form-control" name="image" accept="image/*">
                                <small class="text-muted">Format: JPG, PNG, JPEG | Maks 2MB</small>
                            </div>
                        </div>
                    </div>

                    <!-- CREATED & UPDATED INFO -->
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Dibuat Pada</label>
                            <input type="text" class="form-control bg-light" value="<?= $user['created_at'] ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Diperbarui Terakhir</label>
                            <input type="text" class="form-control bg-light" value="<?= $user['updated_at'] ?>" readonly>
                        </div>
                    </div>

                    <!-- TOMBOL -->
                    <div class="d-flex justify-content-end mt-4">
                        <a href="index.php" class="btn btn-secondary me-2">
                            <i class="fas fa-arrow-left me-1"></i> Batal
                        </a>
                        <button type="submit" name="tombol" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<style>
    main {
        margin-top: 100px;
        margin-left: 250px;
        padding: 20px;
    }

    .card {
        border-radius: 1rem;
    }

    label.form-label {
        color: #333;
    }

    input.form-control,
    select.form-select {
        border-radius: 0.5rem;
    }

    input[readonly] {
        background-color: #f5f5f5;
        color: #666;
    }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>