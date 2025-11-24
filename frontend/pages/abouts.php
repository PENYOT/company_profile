<?php
$qHome = "SELECT * FROM abouts LIMIT 1";
$resHome = mysqli_query($connect, $qHome) or die(mysqli_error($connect));
$item = $resHome->fetch_object();
?>

<!-- About Start -->
<div class="container-fluid about-section d-flex align-items-center py-5">
    <div class="container py-5">
        <div class="text-center mx-auto mb-5" style="max-width: 800px;">
            <h1 class="display-4 fw-bold text-white">Profile Kami</h1>
            <p class="lead text-white">Kenali lebih dekat tentang sejarah, nilai, dan perjalanan kami sebagai institusi pendidikan.</p>
        </div>

        <div class="row g-5 align-items-center">
            <!-- Left Image -->
            <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="position-relative overflow-hidden rounded shadow ps-5 pt-5 h-100" style="min-height: 460px;">
                    <img class="position-absolute w-100 h-100 rounded" src="../../storages/abouts/<?= $item->school_banner ?>" alt="<?= $item->school_name ?>" style="object-fit: cover;" />

                    <!-- Badge -->
                    <div class="position-absolute top-0 start-0 bg-white rounded shadow pe-2 pb-2" style="width: 180px; height: 180px;">
                        <div class="d-flex flex-column justify-content-center text-center bg-primary rounded h-100 p-3">
                            <h1 class="text-white mb-0">18</h1>
                            <h5 class="text-white">Tahun</h5>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Content -->
            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                <div class="h-100 text-white">
                    <h2 class="mb-4">Sejarah Singkat Kami</h2>
                    <p class="fs-5 mb-4"><?= substr($item->school_description, 0, 600) ?>...</p>

                    <!-- Icons -->
                    <div class="row g-4 mb-4">
                        <!-- Tagline -->
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-quote fs-3 text-white me-3"></i>
                                <h6 class="mb-0"><?= $item->school_tagline ?></h6>
                            </div>
                        </div>

                        <!-- Since -->
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-calendar-check fs-3 text-white me-3"></i>
                                <h6 class="mb-0">Sejak <?= $item->since ?></h6>
                            </div>
                        </div>

                        <!-- Website -->
                        <?php if (!empty($item->school_website)): ?>
                            <div class="col-sm-12">
                                <div class="d-flex align-items-start">
                                    <i class="bi bi-globe fs-3 text-white me-3"></i>
                                    <h6 class="mb-0">
                                        <a href="<?= $item->school_website ?>" class="text-white text-decoration-underline" target="_blank">
                                            <?= $item->school_website ?>
                                        </a>
                                    </h6>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Footer -->
                    <div class="border-top border-light mt-4 pt-4 d-flex align-items-center justify-content-between flex-wrap">
                        <div class="d-flex align-items-center mb-3 mb-md-0">
                            <img class="flex-shrink-0 rounded-circle me-3 shadow" src="../../storages/abouts/<?= $item->school_logo ?>" alt="Profile" width="60" height="60" />
                            <span class="text-white"><?= $item->school_name ?></span>
                        </div>
                        <a href="../action/about.php" class="btn btn-light text-primary fw-semibold px-4 py-2 shadow-sm transition">Lihat Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->

<!-- CSS Styling -->
<style>
    .about-section {
        min-height: 100vh;
        background: linear-gradient(120deg, #5bdbecd8, #0a58ca, #5bdbecd8);
        background-size: 600% 600%;
        animation: gradientBG 15s ease infinite;
        color: white;
    }

    @keyframes gradientBG {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    .btn-light:hover {
        background-color: #e2e6ea;
        color: #084298;
    }

    .transition {
        transition: all 0.3s ease-in-out;
    }

    /* Optional: responsive tweaks */
    @media (max-width: 768px) {
        .about-section {
            padding-top: 60px;
            padding-bottom: 60px;
        }

        .display-4 {
            font-size: 2rem;
        }

        .fs-5 {
            font-size: 1rem;
        }
    }
</style>