<?php
$qHome = "SELECT * FROM abouts WHERE id = 13";
$resHome = mysqli_query($connect, $qHome) or die(mysqli_error($connect));
$item = $resHome->fetch_object();
?>

<!-- Carousel Start -->
<div class="container-fluid p-0 wow fadeIn" data-wow-delay="0.1s">
    <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">

            <!-- SLIDE 1 -->
            <div class="carousel-item active" style="height: 100vh;">
                <img
                    src="../../storages/abouts/<?= htmlspecialchars($item->school_banner) ?>"
                    class="w-100 h-100"
                    style="object-fit: cover;"
                    alt="Banner Sekolah">
                <!-- Teks di atas gambar -->
                <div class="carousel-caption d-flex align-items-center justify-content-start h-100 text-start">
                    <div class="bg-dark bg-opacity-50 p-4 rounded-4 ms-lg-5 animate__animated animate__fadeInLeft" style="max-width: 900px;">
                        <h5 class="text-primary fw-bold mb-2 text-uppercase">Selamat Datang di</h5>
                        <h1 class="display-3 fw-bold text-white mb-4"><?= htmlspecialchars($item->school_name) ?></h1>
                        <p class="lead text-light mb-4">Kami berkomitmen memberikan pendidikan terbaik bagi generasi masa depan.</p>
                        <a href="#about" class="btn btn-primary rounded-pill py-2 px-4">Selengkapnya</a>
                    </div>
                </div>
            </div>

            <!-- SLIDE 2 -->
            <div class="carousel-item" style="height: 100vh;">
                <img
                    src="../../storages/abouts/<?= htmlspecialchars($item->school_logo) ?>"
                    class="w-100 h-100"
                    style="object-fit: cover;"
                    alt="Logo Sekolah">
                <!-- Teks di atas gambar -->
                <div class="carousel-caption d-flex align-items-center justify-content-end h-100 text-end">
                    <div class="bg-dark bg-opacity-50 p-4 rounded-4 me-lg-5 animate__animated animate__fadeInRight" style="max-width: 1000px;">
                        <h5 class="text-primary fw-bold mb-2 text-uppercase">Tagline Sekolah</h5>
                        <h1 class="display-3 fw-bold text-white mb-4"><?= htmlspecialchars($item->school_tagline) ?></h1>
                        <p class="lead text-light mb-4"><?= htmlspecialchars($item->school_tagline) ?></p>
                        <a href="#contact" class="btn btn-outline-light rounded-pill py-2 px-4">Hubungi Kami</a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Control Buttons -->
        <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon rounded-circle p-2" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
            <span class="carousel-control-next-icon rounded-circle p-2" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>
<!-- Carousel End -->