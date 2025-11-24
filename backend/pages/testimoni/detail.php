<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>

<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <h1 class="mt-4">Testimonials</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Detail Testimonial</li>
                </ol>
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white d-flex align-items-center">
                        <i class="bi bi-chat-quote me-2"></i>
                        <strong>Detail Testimoni</strong>
                    </div>
                    <div class="card-body">
                        <?php
                        include '../../actions/testimonials/show.php';
                        ?>
                        <form>
                            <!-- Foto & Nama -->
                            <div class="col-md-6 text-center mx-auto">
                                <div class="p-4 border rounded bg-light">
                                    <img src="../../../storages/testimonials/<?= $testimonial->image ?>"
                                        class="img-fluid rounded-circle shadow-sm mb-2"
                                        style="max-width: 200px;"
                                        alt="Foto Testimoni">
                                    <h4 class="fw-bold mt-2"><?= htmlspecialchars($testimonial->name) ?></h4>
                                    <p>
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="bi <?= $i <= $testimonial->rating ? 'bi-star-fill text-warning' : 'bi-star text-muted' ?>"></i>
                                        <?php endfor; ?>
                                    </p>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <input type="text" class="form-control"
                                    value="<?= htmlspecialchars($testimonial->status) ?>"
                                    disabled>
                            </div>

                            <!-- Pesan -->
                            <div class="mb-3">
                                <label class="form-label">Pesan</label>
                                <textarea class="form-control" rows="4" disabled><?= htmlspecialchars($testimonial->message) ?></textarea>
                            </div>

                            <!-- Tombol Kembali -->
                            <div class="d-flex justify-content-end">
                                <a href="index.php" class="btn btn-secondary me-2">Kembali</a>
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