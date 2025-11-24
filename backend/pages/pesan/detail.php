<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';

// --- CEK VALIDASI ID ---
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div class='alert alert-danger text-center mt-5'>ID pesan tidak ditemukan.</div>";
    exit;
}

$id = intval($_GET['id']);
$qmsg = "SELECT * FROM message WHERE id = '$id'";
$result = mysqli_query($connect, $qmsg) or die(mysqli_error($connect));
$item = mysqli_fetch_object($result);

if (!$item) {
    echo "<div class='alert alert-warning text-center mt-5'>Data pesan tidak ditemukan.</div>";
    exit;
}
?>

<main>
    <div class="container-fluid px-4">
        <!-- Judul Halaman -->
        <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
            <div>
                <h3 class="fw-bold mb-0">Detail Pesan</h3>
                <small class="text-muted">Informasi lengkap pesan dari pengunjung</small>
            </div>
            <a href="./index.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <!-- Card Detail -->
        <div class="card shadow border-0 rounded-3">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-envelope-paper me-2"></i> Informasi Pesan
            </div>

            <div class="card-body p-4">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Nama Pengirim:</strong></p>
                        <p class="text-muted mb-3"><?= htmlspecialchars($item->name) ?></p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Email:</strong></p>
                        <p class="text-muted mb-3"><?= htmlspecialchars($item->email) ?></p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Nomor Telepon:</strong></p>
                        <p class="text-muted mb-3"><?= htmlspecialchars($item->telephone) ?></p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Subjek:</strong></p>
                        <p class="text-muted mb-3"><?= htmlspecialchars($item->subject) ?></p>
                    </div>
                </div>

                <div class="mb-3">
                    <p class="mb-2"><strong>Isi Pesan:</strong></p>
                    <div class="border rounded p-3 bg-light" style="min-height: 100px;">
                        <?= nl2br(htmlspecialchars($item->message)) ?>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <small class="text-muted">
                        <i class="bi bi-clock me-1"></i>
                        Dikirim pada: <?= date("d M Y, H:i", strtotime($item->created_at)) ?>
                    </small>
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
        background-color: #f8f9fa;
        min-height: 100vh;
    }

    .card {
        transition: all 0.3s ease-in-out;
    }

    .card:hover {
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
    }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>
