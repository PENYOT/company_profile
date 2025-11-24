<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';

// Query untuk mengambil semua data pesan, diurutkan dari yang terbaru
$qMessages = "SELECT * FROM message ORDER BY id DESC";
$result = mysqli_query($connect, $qMessages) or die(mysqli_error($connect));
$count = mysqli_num_rows($result);
?>

<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold mb-0">Pesan Masuk</h3>
                        <small class="text-muted">Daftar pesan dari pengunjung situs</small>
                    </div>
                </div>

                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 text-white">
                            <i class="bi bi-envelope-fill me-2"></i> Daftar Pesan
                        </h6>
                        <span class="badge bg-light text-primary"><?= $count ?> Data</span>
                    </div>

                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered align-middle mb-0">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Telepon</th>
                                        <th>Subjek</th>
                                        <th>Pesan</th>
                                        <th>Dikirim Pada</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($count > 0):
                                        $no = 1;
                                        while ($item = mysqli_fetch_object($result)): ?>
                                            <tr>
                                                <td class="text-center"><?= $no++ ?></td>
                                                <td><?= htmlspecialchars($item->name) ?></td>
                                                <td><?= htmlspecialchars($item->email) ?></td>
                                                <td><?= htmlspecialchars($item->telephone) ?></td>
                                                <td><?= htmlspecialchars($item->subject) ?></td>
                                                <td><?= htmlspecialchars(substr($item->message, 0, 50)) ?><?= strlen($item->message) > 50 ? '...' : '' ?></td>
                                                <td class="text-center"><?= htmlspecialchars($item->created_at) ?></td>
                                                <td class="text-center">
                                                    <a href="./detail.php?id=<?= $item->id ?>"
                                                        class="btn btn-sm btn-outline-info me-1" title="Lihat Detail">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="../../actions/message/destroy.php?id=<?= $item->id ?>"
                                                        class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus pesan ini?')">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile;
                                    else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center text-muted">Belum ada pesan masuk.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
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
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>