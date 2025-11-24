<?php
include '../../partials/header.php';

$qweek = "
  SELECT YEARWEEK(created_at, 1) AS minggu, COUNT(*) AS total
  FROM message
  GROUP BY YEARWEEK(created_at, 1)
  ORDER BY minggu ASC
";
$resWeek = mysqli_query($connect, $qweek) or die(mysqli_error($connect));

$labels = [];
$values = [];
$mingguke = 1;

while ($row = mysqli_fetch_assoc($resWeek)) {
    $labels[] = "Minggu " . $mingguke;
    $values[] = $row['total'];
    $mingguke++;
}

// Ambil 5 pesan terbaru
$recentMessagesQuery = "SELECT * FROM message ORDER BY created_at DESC LIMIT 5";
$recentMessages = mysqli_query($connect, $recentMessagesQuery);

$userId = $_SESSION['user_id'] ?? null;

?>

<?php if (isset($_GET['forbidden'])): ?>
    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
        <strong>Akses Ditolak!</strong> Anda tidak memiliki izin untuk membuka halaman tersebut.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="d-flex">
    <!-- Konten -->
    <div class="flex-grow-1 d-flex flex-column min-vh-100" style="margin-left:300px; margin-top:70px;">

        <!-- Navbar -->
        <?php include '../../partials/navbar.php'; ?>

        <!-- Sidebar -->
        <?php include '../../partials/sidebar.php'; ?>

        <!-- Isi Konten -->
        <main class="flex-grow-1">
            <div class="container py-4">

                <!-- ROW UTAMA -->
                <div class="row g-4">

                    <!-- Grafik Pesan Masuk -->
                    <div class="col-lg-7">
                        <div class="card shadow-sm border-3 rounded-5">
                            <div class="card-body">
                                <h4 class="mb-2"><i class="bi bi-bar-chart-line me-2"></i>Jumlah Pesan Masuk</h4>
                                <p class="text-muted mb-4">Data pesan per minggu</p>
                                <div id="chart-pesan" style="height: 300px;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Cuaca & Status -->
                    <div class="col-lg-5">
                        <?php
                        if ($userId) {
                            // Query ambil user berdasarkan id
                            $query = "SELECT * FROM users WHERE id = '$userId'";
                            $result = mysqli_query($connect, $query) or die(mysqli_error($connect));
                            $item = mysqli_fetch_object($result);
                        } else {
                            $item = null; // fallback supaya tidak error di HTML
                        }
                        ?>
                        <div class="card shadow-sm border-3 rounded-5">
                            <div class="card-body">

                                <!-- Pengguna -->
                                <div class="text-center mb-2">
                                    <img src="../../../storages/user/<?= $item->image ?>"
                                        alt="Pengguna"
                                        class="rounded-circle mb-2 shadow-sm"
                                        style="width: 80px; height: 80px; object-fit: cover; border: 3px solid #f1f1f1;">
                                    <h5>Login sebagai <strong><?= htmlspecialchars(ucfirst($item->role)) ?></strong></h5>
                                </div>

                                <!-- Judul Cuaca -->
                                <div class="d-flex align-items-center mb-3">
                                    <h4 class="card-title mb-0">Laporan Cuaca</h4>
                                    <select class="form-select w-auto ms-auto">
                                        <option selected>Hari Ini</option>
                                        <option value="1">Mingguan</option>
                                    </select>
                                </div>

                                <!-- Waktu -->
                                <div class="text-center text-secondary fw-medium mb-3" id="datetime"></div>

                                <!-- Cuaca Utama -->
                                <div class="d-flex align-items-center">
                                    <div class="text-primary display-5 me-3">
                                        <i class="ti ti-cloud"></i>
                                        <span id="temperature">--<sup>°C</sup></span>
                                    </div>
                                    <div>
                                        <h5 class="mb-0" id="weather-summary">Memuat...</h5>
                                        <small id="location">Yogyakarta, Indonesia</small>
                                    </div>
                                </div>

                                <!-- Detail Cuaca -->
                                <table class="table table-borderless mt-3">
                                    <tbody>
                                        <tr>
                                            <td>Kecepatan Angin</td>
                                            <td class="fw-medium" id="wind-speed">--</td>
                                        </tr>
                                        <tr>
                                            <td>Kelembapan</td>
                                            <td class="fw-medium" id="humidity">--</td>
                                        </tr>
                                        <tr>
                                            <td>Tutup Awan</td>
                                            <td class="fw-medium" id="cloud-cover">--</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <hr />

                                <!-- Prakiraan Jam Berikutnya -->
                                <ul class="list-unstyled row text-center city-weather-days mb-0" id="hourly-forecast">
                                    <!-- Diisi oleh JavaScript -->
                                </ul>

                            </div>
                        </div>
                    </div>

                    <!-- Pesan Terbaru -->
                    <div class="col-lg-12">
                        <div class="card shadow-sm border-3 rounded-5">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="card-title mb-0">Pesan Terbaru</h5>
                                    <a href="../../pages/message/index.php" class="btn btn-sm btn-primary">Lihat Semua</a>
                                </div>
                                <ul class="list-group list-group-flush">
                                    <?php while ($msg = mysqli_fetch_object($recentMessages)): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-start">
                                            <div class="ms-2 me-auto">
                                                <div class="fw-bold"><?= htmlspecialchars($msg->name) ?></div>
                                                <?= htmlspecialchars($msg->subject) ?> -
                                                <small class="text-muted"><?= date("d M Y H:i", strtotime($msg->created_at)) ?></small>
                                            </div>
                                            <a href="../../pages/message/detail.php?id=<?= $msg->id ?>" class="badge bg-success text-decoration-none">Detail</a>
                                        </li>
                                    <?php endwhile; ?>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- STATUS LOGIN ADMIN & STAFF -->
                    <div class="col-lg-12">
                        <div class="card shadow-sm border-3 rounded-4 overflow-hidden">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div>
                                        <h4 class="card-title mb-0 fw-bold text-primary">Status Login Pengguna</h4>
                                        <p class="text-muted mb-0">Aktivitas login dan logout terbaru</p>
                                    </div>
                                    <div class="dropdown">
                                        <a href="#" class="text-muted" data-bs-toggle="dropdown">
                                            <i class="ti ti-dots fs-5"></i>
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item" href="#">Lihat Semua Aktivitas</a></li>
                                        </ul>
                                    </div>
                                </div>

                                <?php
                                // Ambil data user login dengan JOIN ke tabel users
                                $qUsers = "
                                    SELECT u.name, u.role, ua.created_at AS login_at, ua.logout_at
                                    FROM user_activities ua
                                    LEFT JOIN users u ON ua.user_id = u.id
                                    WHERE ua.activity = 'login'
                                    ORDER BY ua.created_at DESC LIMIT 5
                                ";
                                $resUsers = mysqli_query($connect, $qUsers) or die(mysqli_error($connect));

                                // Jika tidak ada data
                                if (mysqli_num_rows($resUsers) == 0): ?>
                                    <div class="text-center py-4 text-muted">Belum ada data login pengguna.</div>
                                    <?php else:
                                    while ($user = mysqli_fetch_assoc($resUsers)):
                                        // Tentukan warna berdasarkan role
                                        $color = ($user['role'] == 'admin') ? 'primary' : 'success';
                                        $icon = ($user['role'] == 'admin') ? 'ti-crown' : 'ti-user';
                                    ?>
                                        <div class="py-3 px-2 d-flex align-items-center border-bottom">
                                            <span class="btn btn-<?= $color ?> btn-sm rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="ti <?= $icon ?> fs-6 text-white"></i>
                                            </span>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1 fw-semibold"><?= htmlspecialchars($user['name']) ?></h6>
                                                <small class="text-muted">Role: <?= ucfirst($user['role']) ?></small>
                                                <div class="mt-1">
                                                    <small class="d-block text-success">
                                                        <i class="bi bi-box-arrow-in-right me-1"></i> Login: <?= !empty($user['login_at']) ? date("d M Y, H:i", strtotime($user['login_at'])) : '-' ?>
                                                    </small>
                                                    <small class="d-block text-danger">
                                                        <i class="bi bi-box-arrow-right me-1"></i> Logout: <?= !empty($user['logout_at']) ? date("d M Y, H:i", strtotime($user['logout_at'])) : '-' ?>
                                                    </small>
                                                </div>
                                            </div>
                                            <span class="badge bg-light text-muted ms-auto"><?= ($user['role'] == 'admin') ? 'Admin' : 'Staff' ?></span>
                                        </div>
                                <?php endwhile;
                                endif; ?>
                            </div>
                        </div>
                    </div>

                </div> <!-- /.row -->

            </div> <!-- /.container -->
        </main>
        <!-- <style>
    .card {
    transition: 0.3s ease;
  }
  .card:hover {
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
  }
  .btn i {
    line-height: 1;
  }
</style> -->

        <!-- Footer -->
        <?php
        include '../../partials/footer.php';
        include '../../partials/script.php';
        ?>

        <!-- Chart Script -->
        <script>
            var pesanLabels = <?= json_encode($labels) ?>;
            var pesanValues = <?= json_encode($values) ?>;
        </script>
        <script src="../../template/assets/js/pesan.js"></script>
        <script src="../../template/assets/js/cuaca.js"></script>


    </div>