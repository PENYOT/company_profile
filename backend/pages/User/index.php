<?php
session_start();

// Cegah akses langsung jika belum login
if (!isset($_SESSION['role'])) {
    header("Location: ../../auth/login.php");
    exit;
}

// Cegah staff membuka halaman admin
if ($_SESSION['role'] !== 'admin') {
    // Redirect ke dashboard
    header("Location: ../dashboard/index.php?forbidden=1");
    exit;
}
?>

<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';

// Ambil data user dari database
$query = "SELECT * FROM users ORDER BY id DESC";
$result = mysqli_query($connect, $query) or die(mysqli_error($connect));
$count = mysqli_num_rows($result);
?>

<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">

                <!-- Header Halaman -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold mb-0">Data Pengguna</h3>
                        <small class="text-muted">Daftar seluruh pengguna sistem</small>
                    </div>
                    <a href="./create.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Pengguna
                    </a>
                </div>

                <!-- Card Tabel -->
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h6 class="mb-0"><i class="bi bi-people me-2"></i> Daftar Pengguna</h6>
                        <span class="badge bg-light text-primary"><?= $count ?> Data</span>
                    </div>

                    <div class="card-body p-4">
                        <?php if ($count > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered align-middle mb-0">
                                    <thead class="table-light text-center">
                                        <tr>
                                            <th width="5%">No</th>
                                            <th>Profile</th>
                                            <th>Nama Lengkap</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th width="18%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        while ($row = mysqli_fetch_object($result)):
                                            $Gambar = !empty($row->image)
                                                ? "../../../storages/user/{$row->image}"
                                                : "https://via.placeholder.com/50";
                                        ?>
                                            <tr>
                                                <td class="text-center"><?= $no++; ?></td>
                                                <td class="text-center">
                                                    <img src="<?= htmlspecialchars($Gambar) ?>"
                                                        alt="gambar" width="50" height="50"
                                                        class="rounded-circle border">
                                                </td>
                                                <td><?= htmlspecialchars($row->name); ?></td>
                                                <td><?= htmlspecialchars($row->email); ?></td>
                                                <td class="text-center">
                                                    <span class="badge <?= $row->role === 'admin' ? 'bg-danger' : 'bg-secondary'; ?>">
                                                        <?= htmlspecialchars(ucfirst($row->role)); ?>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <a href="./detail.php?id=<?= $row->id ?>"
                                                        class="btn btn-sm btn-outline-success me-1"
                                                        title="Lihat">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="./edit.php?id=<?= $row->id ?>"
                                                        class="btn btn-sm btn-outline-warning me-1"
                                                        title="Edit">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <a href="../../actions/user/destroy.php?id=<?= $row->id ?>"
                                                        class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Apakah anda yakin ingin menghapus pengguna ini?')"
                                                        title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info text-center mb-0">
                                <i class="bi bi-info-circle me-2"></i> Belum ada data pengguna.
                            </div>
                        <?php endif; ?>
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
        /* agar tidak ketutup sidebar */
        padding: 20px;
    }

    table th {
        background-color: #f8f9fa;
    }

    .badge {
        font-size: 0.8rem;
        padding: 0.5em 0.7em;
    }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>