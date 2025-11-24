<?php
include '../partials/header.php';
include '../partials/navbar.php';

$qBlog = "SELECT * FROM blogs ORDER BY update_at DESC";
$resBlog = mysqli_query($connect, $qBlog) or die(mysqli_error($connect));
?>

<!-- Header Section -->
<header class="position-relative overflow-hidden text-white"
    style="background: linear-gradient(135deg, #4facfe 0%, #6610f2 100%);
           min-height: 380px; display: flex; align-items: center;">

    <div class="container text-center position-relative z-1">
        <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInDown">Berita & Artikel Terbaru</h1>
        <p class="lead mb-4 animate__animated animate__fadeInUp">Jelajahi inspirasi, informasi, dan cerita menarik seputar kegiatan sekolah kami.</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Berita</li>
            </ol>
        </nav>
    </div>
</header>

<!-- Blog Section -->
<section class="py-5" style="background: #f8fbff;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary display-6 animate__animated animate__fadeInUp">Artikel Terbaru</h2>
            <p class="text-muted">Ikuti kabar terbaru, kisah inspiratif, dan pencapaian terbaik dari sekolah kami.</p>
        </div>

        <div class="row g-4">
            <?php $delay = 0.1;
            while ($item = mysqli_fetch_object($resBlog)) { ?>
                <div class="col-lg-3 col-md-6 wow animate__animated animate__fadeInUp" data-wow-delay="<?= $delay ?>s">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden blog-card h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="../../storages/blogs/<?= $item->image ?>"
                                alt="<?= htmlspecialchars($item->tittle) ?>"
                                class="card-img-top"
                                style="height: 230px; object-fit: cover;">
                        </div>
                        <div class="card-body p-4">
                            <small class="text-muted d-block mb-2"><i class="bi bi-calendar-event"></i> <?= date('d M Y', strtotime($item->update_at)) ?></small>
                            <h5 class="fw-bold mb-2 text-dark"><?= htmlspecialchars($item->tittle) ?></h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">
                                <?= substr(strip_tags($item->content), 0, 90) ?>...
                            </p>
                            <button class="btn btn-outline-primary btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#blogModal<?= $item->id ?>">
                                Baca Selengkapnya
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="blogModal<?= $item->id ?>" tabindex="-1" aria-labelledby="blogModalLabel<?= $item->id ?>" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content border-2 shadow-lg rounded-4 overflow-hidden animate-modal">

                            <!-- Header -->
                            <div class="modal-header border-0 text-white py-3"
                                style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                                <h5 class="modal-title fw-semibold"><?= htmlspecialchars($item->tittle) ?></h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>

                            <!-- Body -->
                            <div class="modal-body p-4 text-center">
                                <div class="d-flex justify-content-center mb-4">
                                    <img src="../../storages/blogs/<?= $item->image ?>"
                                        alt="<?= htmlspecialchars($item->tittle) ?>"
                                        class="img-fluid rounded-4 shadow-lg zoom-img"
                                        style="max-height: 400px; object-fit: cover; width: 100%; max-width: 700px;">
                                </div>
                                <p class="text-muted small mb-3"><i class="bi bi-calendar-event me-1"></i> <?= date('d M Y', strtotime($item->update_at)) ?></p>
                                <div class="text-start px-3">
                                    <p style="text-align: justify; line-height: 1.7;"><?= nl2br($item->content) ?></p>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div class="modal-footer border-0 bg-light justify-content-center">
                                <button class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                                    <i class="bi bi-x-circle me-1"></i> Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            <?php $delay += 0.1;
            } ?>
        </div>
    </div>
</section>

<!-- CSS -->
<style>
    .blog-card {
        transition: all 0.4s ease;
        background: #fff;
    }

    .blog-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .blog-card img {
        transition: transform 0.4s ease;
    }

    .blog-card:hover img {
        transform: scale(1.07);
    }

    /* Animasi modal */
    .animate-modal {
        animation: fadeUp 0.4s ease;
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Efek zoom halus pada gambar */
    .zoom-img {
        transition: transform 0.5s ease, box-shadow 0.4s ease;
    }

    .zoom-img:hover {
        transform: scale(1.03);
        box-shadow: 0 0 25px rgba(0, 0, 0, 0.2);
    }

    /* Gaya konten modal */
    .modal-content {
        border-radius: 1rem;
        overflow: hidden;
        backdrop-filter: blur(8px);
    }

    .modal-header h5 {
        font-size: 1.25rem;
    }

    .modal-body {
        background-color: #fff;
    }

    .modal-footer {
        border-top: none;
    }

    /* Responsif */
    @media (max-width: 768px) {
        .modal-body img {
            max-height: 250px;
        }
    }
</style>

<!-- Animate.css & WOW.js -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
<script>
    new WOW().init();
</script>

<?php
include '../partials/footer.php';
include '../partials/script.php';
?>