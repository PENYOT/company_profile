<?php
$qHome = "SELECT * FROM announcements LIMIT 3";
$resHome = mysqli_query($connect, $qHome) or die(mysqli_error($connect));
?>

<!-- Pengumuman Section Start -->
<section class="container-fluid pengumuman-section py-5">
    <div class="container py-5">
        <div class="text-center mb-5 animate-fade-down">
            <h1 class="display-4 fw-bold text-dark">📢 Pengumuman</h1>
            <p class="text-muted fs-5">Lihat informasi terbaru dari kami</p>
        </div>

        <div class="row g-4 justify-content-center">
            <?php while ($item = $resHome->fetch_object()) : ?>
                <div class="col-lg-4 col-md-6 animate-fade-up">
                    <div class="card h-100 shadow-sm border-0">
                        <!-- Gambar Pengumuman -->
                        <img
                            src="../../storages/pengumuman/<?= $item->announcements_image ?>"
                            class="card-img-top"
                            alt="Gambar Pengumuman"
                            style="height: 220px; object-fit: contain; background-color: #f8f9fa;" />

                        <!-- Konten Card -->
                        <div class="card-body d-flex flex-column text-center">
                            <h5 class="card-title"><?= $item->announcements_tittle ?></h5>
                            <button
                                class="btn btn-outline-primary mt-auto"
                                data-bs-toggle="modal"
                                data-bs-target="#announcementModal<?= $item->id ?>">
                                Detail
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Modal Detail Pengumuman -->
                <div class="modal fade" id="announcementModal<?= $item->id ?>" tabindex="-1" aria-labelledby="announcementModalLabel<?= $item->id ?>" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><?= $item->announcements_tittle ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body">
                                <img
                                    src="../../storages/pengumuman/<?= $item->announcements_image ?>"
                                    class="img-fluid rounded mb-3"
                                    style="width: 100%; max-height: 400px; object-fit: cover;"
                                    alt="Gambar Pengumuman" />
                                <p class="text-secondary small">📅 <?= $item->date ?></p>
                                <p><?= nl2br($item->announcements_description) ?></p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Tombol Lihat Selengkapnya -->
        <div class="text-center mt-5 animate-slide-up">
            <a href="pengumuman.php" class="btn btn-primary btn-lg shadow-sm px-4 py-2">
                Lihat Selengkapnya →
            </a>
        </div>
    </div>
</section>

<style>
    .pengumuman-section {
        background: linear-gradient(135deg, #f0f4ff, #ffffff);
        min-height: 700px;
        padding-top: 50px;
        padding-bottom: 50px;
        overflow: hidden;
    }

    .card {
        border-radius: 12px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }

    .card-img-top {
        max-height: 220px;
        object-fit: contain;
        background-color: #f1f1f1;
        padding: 10px;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: bold;
        color: #333;
        margin-bottom: 1rem;
    }

    .btn-outline-primary {
        font-size: 0.9rem;
        padding: 6px 16px;
        border-radius: 6px;
    }

    .btn-primary {
        background-color: #0d6efd;
        border: none;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #084298;
        transform: translateY(-2px);
    }

    /* ✨ Animasi Fade & Slide ✨ */
    .animate-fade-up,
    .animate-fade-down,
    .animate-slide-up {
        opacity: 0;
        transform: translateY(40px);
        animation: fadeUp 0.8s ease forwards;
    }

    .animate-fade-down {
        transform: translateY(-30px);
        animation: fadeDown 0.8s ease forwards;
    }

    .animate-slide-up {
        transform: translateY(60px);
        animation: slideUp 1s ease forwards;
    }

    /* Keyframes */
    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(60px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Delay efek muncul per-card */
    .animate-fade-up:nth-child(1) {
        animation-delay: 0.2s;
    }

    .animate-fade-up:nth-child(2) {
        animation-delay: 0.4s;
    }

    .animate-fade-up:nth-child(3) {
        animation-delay: 0.6s;
    }

    @media (max-width: 768px) {
        .card-title {
            font-size: 1rem;
        }
    }
</style>