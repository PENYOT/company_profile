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
// Pastikan file koneksi dan partials sudah ada
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';

// Ambil data aktivitas + join nama user
$query = "
    SELECT 
        ua.id, 
        ua.user_id, 
        u.name AS user_name,
        ua.activity, 
        ua.created_at, 
        ua.logout_at, 
        ua.ip_address, 
        ua.user_agent, 
        ua.description
    FROM 
        user_activities ua
    LEFT JOIN 
        users u ON ua.user_id = u.id
    ORDER BY 
        ua.created_at DESC
";

$result = mysqli_query($connect, $query) or die(mysqli_error($connect));
$count  = mysqli_num_rows($result);
?>

<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">

                <!-- Header Halaman -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold mb-0">Log Aktivitas Pengguna</h3>
                        <small class="text-muted">Daftar lengkap riwayat login, logout, durasi aktif, dan aktivitas sistem lainnya.</small>
                    </div>
                </div>

                <!-- Card Tabel -->
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i> Riwayat Aktivitas</h6>
                        <span class="badge bg-light text-success"><?= $count ?> Data</span>
                    </div>

                    <div class="card-body p-4">
                        <?php if ($count > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered align-middle mb-0" id="activityTable">
                                    <thead class="table-light text-center">
                                        <tr>
                                            <th width="5%">No</th>
                                            <th width="15%">Nama Pengguna</th>
                                            <th width="10%">Aktivitas</th>
                                            <th width="15%">Waktu Login</th>
                                            <th width="15%">Waktu Logout</th>
                                            <th width="10%">Durasi Login</th> <!-- 🆕 -->
                                            <th width="8%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1;
                                        while ($row = mysqli_fetch_assoc($result)) :
                                            $activity = htmlspecialchars($row['activity']);
                                            $userName = htmlspecialchars($row['user_name'] ?? 'Tidak Diketahui');

                                            // Tentukan warna badge aktivitas
                                            $badgeClass = match (true) {
                                                str_contains($activity, 'Login')  => 'bg-primary',
                                                str_contains($activity, 'Logout') => 'bg-danger',
                                                str_contains($activity, 'Create') => 'bg-success',
                                                str_contains($activity, 'Delete') => 'bg-warning text-dark',
                                                default => 'bg-secondary'
                                            };

                                            // Format waktu login & logout
                                            $loginTime  = $row['created_at'] ? date('d M Y, H:i:s', strtotime($row['created_at'])) : '-';
                                            $logoutTime = $row['logout_at'] ? date('d M Y, H:i:s', strtotime($row['logout_at'])) : '-';

                                            // Hitung durasi login (🆕)
                                            if ($row['logout_at']) {
                                                $loginTimestamp  = strtotime($row['created_at']);
                                                $logoutTimestamp = strtotime($row['logout_at']);
                                                $durationSeconds = $logoutTimestamp - $loginTimestamp;

                                                if ($durationSeconds < 60) {
                                                    $duration = $durationSeconds . " detik";
                                                } elseif ($durationSeconds < 3600) {
                                                    $duration = floor($durationSeconds / 60) . " menit";
                                                } else {
                                                    $hours   = floor($durationSeconds / 3600);
                                                    $minutes = floor(($durationSeconds % 3600) / 60);
                                                    $duration = $hours . " jam " . $minutes . " menit";
                                                }
                                            } else {
                                                $duration = "<span class='text-success fw-semibold'>Sedang Aktif</span>";
                                            }
                                        ?>
                                            <tr>
                                                <td class="text-center"><?= $no++; ?></td>
                                                <td><?= $userName; ?></td>
                                                <td class="text-center">
                                                    <span class="badge <?= $badgeClass; ?> text-white"><?= $activity; ?></span>
                                                </td>
                                                <td><?= $loginTime; ?></td>
                                                <td><?= $logoutTime; ?></td>
                                                <td class="text-center"><?= $duration; ?></td> <!-- 🆕 -->
                                                <td class="text-center">
                                                    <a href="detail.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-info text-white" title="Lihat Detail">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="../../actions/useraktifiti/destroy.php?id=<?= $row['id']; ?>"
                                                        onclick="return confirm('Yakin ingin menghapus log ini?');"
                                                        class="btn btn-sm btn-danger" title="Hapus">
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
                                <i class="bi bi-info-circle me-2"></i> Belum ada data aktivitas yang tercatat.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>

<!-- Styling tambahan -->
<style>
    main {
        margin-top: 120px;
        margin-left: 250px;
        padding: 20px;
    }

    .badge {
        font-size: 0.8rem;
        padding: 0.4em 0.6em;
        font-weight: 600;
    }

    .user-agent-col {
        max-width: 250px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        font-size: 0.85rem;
    }

    table th {
        background-color: #f8f9fa;
        text-transform: uppercase;
        font-size: 0.85rem;
    }
</style>

<!-- DataTables (opsional) -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof $ !== 'undefined' && $.fn.DataTable) {
            $('#activityTable').DataTable({
                order: [
                    [3, 'desc']
                ],
                pageLength: 10,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                }
            });
        }
    });
</script>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>