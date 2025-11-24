<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';

// Ambil ID dari parameter URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Cek data aktivitas berdasarkan ID
$query = "
    SELECT 
        ua.*, 
        u.name AS user_name, 
        u.email AS user_email
    FROM 
        user_activities ua
    LEFT JOIN 
        users u ON ua.user_id = u.id
    WHERE ua.id = $id
    LIMIT 1
";
$result = mysqli_query($connect, $query) or die(mysqli_error($connect));
$data = mysqli_fetch_assoc($result);
?>

<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <h1 class="mt-4">Aktivitas Pengguna</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Log Aktivitas</a></li>
                    <li class="breadcrumb-item active">Detail Aktivitas</li>
                </ol>

                <div class="card mb-4">
                    <div class="card-header bg-primary text-white d-flex align-items-center">
                        <i class="bi bi-person-lines-fill me-2"></i>
                        <strong>Detail Aktivitas Pengguna</strong>
                    </div>
                    <div class="card-body">
                        <?php if ($data): ?>
                            <form>
                                <div class="row justify-content-center mb-4">
                                    <div class="col-md-6 text-center">
                                        <div class="p-4 border rounded bg-light">
                                            <i class="bi bi-person-circle text-primary" style="font-size: 5rem;"></i>
                                            <h4 class="fw-bold mt-2"><?= htmlspecialchars($data['user_name'] ?? 'Tidak Diketahui'); ?></h4>
                                            <p class="text-muted mb-0"><?= htmlspecialchars($data['user_email'] ?? '-'); ?></p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Aktivitas</label>
                                    <?php
                                    $activity = htmlspecialchars($data['activity']);
                                    $badgeClass = match (true) {
                                        str_contains($activity, 'Login')  => 'bg-primary',
                                        str_contains($activity, 'Logout') => 'bg-danger',
                                        str_contains($activity, 'Create') => 'bg-success',
                                        str_contains($activity, 'Delete') => 'bg-warning text-dark',
                                        default => 'bg-secondary'
                                    };
                                    ?>
                                    <div>
                                        <span class="badge <?= $badgeClass; ?>"><?= $activity; ?></span>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Tanggal / Waktu Login</label>
                                    <input type="text" class="form-control"
                                        value="<?= date('d M Y, H:i:s', strtotime($data['created_at'])); ?>"
                                        disabled>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Tanggal / Waktu Logout</label>
                                    <input type="text" class="form-control"
                                        value="<?= $data['logout_at'] ? date('d M Y, H:i:s', strtotime($data['logout_at'])) : 'Belum Logout'; ?>"
                                        disabled>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Durasi Login</label>
                                    <?php
                                    if ($data['logout_at']) {
                                        $loginTime = strtotime($data['created_at']);
                                        $logoutTime = strtotime($data['logout_at']);
                                        $diff = $logoutTime - $loginTime;
                                        if ($diff < 60) {
                                            $durasi = $diff . " detik";
                                        } elseif ($diff < 3600) {
                                            $durasi = floor($diff / 60) . " menit";
                                        } else {
                                            $jam = floor($diff / 3600);
                                            $menit = floor(($diff % 3600) / 60);
                                            $durasi = "$jam jam $menit menit";
                                        }
                                    } else {
                                        $durasi = "Sedang Aktif";
                                    }
                                    ?>
                                    <input type="text" class="form-control" value="<?= $durasi; ?>" disabled>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">IP Address</label>
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($data['ip_address']); ?>" disabled>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">User Agent</label>
                                    <textarea class="form-control" rows="2" disabled><?= htmlspecialchars($data['user_agent']); ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nama Tabel</label>
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($data['table_name'] ?? '-'); ?>" disabled>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">ID Record</label>
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($data['record_id'] ?? '-'); ?>" disabled>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Deskripsi Aktivitas</label>
                                    <textarea class="form-control" rows="4" disabled><?= nl2br(htmlspecialchars($data['description'] ?? '-')); ?></textarea>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <a href="index.php" class="btn btn-secondary me-2">
                                        <i class="bi bi-arrow-left"></i> Kembali
                                    </a>
                                </div>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-danger">
                                <i class="bi bi-exclamation-triangle me-2"></i> Data tidak ditemukan atau sudah dihapus.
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
        /* agar tidak tertutup navbar */
        margin-left: 250px;
        /* agar tidak tertutup sidebar */
        padding: 20px;
    }

    label.form-label {
        color: #333;
    }

    textarea.form-control[disabled],
    input.form-control[disabled] {
        background-color: #f9fafb;
        color: #555;
    }

    .card-header i {
        font-size: 1.2rem;
    }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>