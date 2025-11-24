<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';

// ✅ Cek apakah parameter id ada
$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<div class='alert alert-danger m-4'>ID user tidak ditemukan.</div>";
    include '../../partials/footer.php';
    exit;
}

// ✅ Query data user berdasarkan id
$query = mysqli_query($connect, "SELECT * FROM users WHERE id = '$id' LIMIT 1");

if (!$query) {
    echo "<div class='alert alert-danger m-4'>Query error: " . mysqli_error($connect) . "</div>";
    include '../../partials/footer.php';
    exit;
}

$user = mysqli_fetch_object($query);

if (!$user) {
    echo "<div class='alert alert-warning m-4'>Data user tidak ditemukan.</div>";
    include '../../partials/footer.php';
    exit;
}
?>

<main>
    <div class="container-fluid mt-4">
        <!-- Judul Halaman -->
        <h1 class="mb-4 fw-bold text-dark"><i class="bi bi-person-badge me-2 text-primary"></i> Detail Pengguna</h1>

        <!-- Breadcrumb -->
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="index.php">Data Pengguna</a></li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>

        <!-- Card Detail -->
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-primary text-white fw-semibold">
                <i class="bi bi-person-circle me-2"></i> Informasi Pengguna
            </div>

            <div class="card-body p-4">
                <div class="row g-4 align-items-center">
                    <!-- Foto Profil -->
                    <div class="col-md-4 text-center">
                        <img src="../../../storages/user/<?= htmlspecialchars($user->image ?: 'default.jpg') ?>"
                            alt="Foto Profil"
                            class="img-thumbnail rounded-circle shadow mb-3"
                            style="width: 180px; height: 180px; object-fit: cover;">

                        <h5 class="mb-1"><?= htmlspecialchars($user->name) ?></h5>
                        <span class="badge bg-info text-dark px-3 py-2">
                            <?= htmlspecialchars(ucfirst($user->role)) ?>
                        </span>
                    </div>

                    <!-- Detail Informasi -->
                    <div class="col-md-8">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <strong><i class="bi bi-person-lines-fill me-2 text-primary"></i>Nama:</strong>
                                <?= htmlspecialchars($user->name) ?>
                            </li>
                            <li class="list-group-item">
                                <strong><i class="bi bi-envelope-fill me-2 text-primary"></i>Email:</strong>
                                <?= htmlspecialchars($user->email) ?>
                            </li>
                            <li class="list-group-item">
                                <strong><i class="bi bi-shield-lock-fill me-2 text-primary"></i>Peran:</strong>
                                <?= htmlspecialchars(ucfirst($user->role)) ?>
                            </li>
                            <li class="list-group-item">
                                <strong><i class="bi bi-calendar-event me-2 text-primary"></i>Dibuat:</strong>
                                <?= htmlspecialchars($user->created_at ?: '-') ?>
                            </li>
                            <li class="list-group-item">
                                <strong><i class="bi bi-clock-history me-2 text-primary"></i>Terakhir Diperbarui:</strong>
                                <?= htmlspecialchars($user->updated_at ?: '-') ?>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="card-footer text-end bg-light border-0">
                <a href="index.php" class="btn btn-secondary px-4">
                    <i class="bi bi-arrow-left-circle me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</main>

<!-- CSS -->
<style>
    main {
        margin-top: 90px;
        margin-left: 250px;
        padding: 20px;
    }

    .card {
        border-radius: 1rem;
    }

    .list-group-item {
        border: none;
        border-bottom: 1px solid #eee;
        padding: 12px 15px;
    }

    .list-group-item:last-child {
        border-bottom: none;
    }

    .breadcrumb a {
        text-decoration: none;
    }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>