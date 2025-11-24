<!-- Font Awesome (harus ada di <head>) -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

<!-- Footer Start -->
<div class="container-fluid bg-dark footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">

            <!-- Kolom Profil -->
            <div class="col-lg-3 col-md-6">
                <h1 class="text-white mb-4">
                    <img class="img-fluid me-2" src="../insure-1.0.0/img/icon/icon-02-light.png" alt="" />
                    SMKN TEMBARAK
                </h1>
                <p>
                    Membangun generasi unggul melalui pendidikan vokasi terbaik,
                    inovasi, dan karakter kuat. Bersama menuju masa depan cerah.
                </p>
            </div>

            <!-- Kolom Alamat -->
            <div class="col-lg-3 col-md-6">
                <h5 class="text-light mb-4">Alamat</h5>
                <p><i class="fa fa-map-marker-alt me-3"></i>Jl. Mantenan, Greges, Kec. Tembarak, Temanggung</p>
                <p><i class="fa fa-phone-alt me-3"></i>(0293) 4903350</p>
                <p><i class="fa fa-envelope me-3"></i>info@smkntembarak.sch.id</p>
            </div>

            <!-- Kolom Tautan Cepat -->
            <div class="col-lg-3 col-md-6">
                <h5 class="text-light mb-4">Tautan Cepat</h5>
                <div class="quick-links">
                    <a class="btn btn-link d-block text-start mb-2" href="../action/about.php">Profil Kami</a>
                    <a class="btn btn-link d-block text-start mb-2" href="../pages/contact.php">Hubungi Kami</a>
                    <a class="btn btn-link d-block text-start mb-2" href="../pages/blog.php">Berita</a>
                    <a class="btn btn-link d-block text-start mb-2" href="../action/about.php#kepsek">Guru dan Staff</a>
                    <a class="btn btn-link d-block text-start" href="#">Support</a>
                </div>
            </div>

            <!-- Kolom Sosial Media Vertikal -->
            <div class="col-lg-3 col-md-6">
                <h5 class="text-light mb-4">Ikuti Kami</h5>
                <div class="social-icons d-flex flex-column">
                    <?php
                    $qHome = "SELECT * FROM social_media";
                    $resHome = mysqli_query($connect, $qHome) or die(mysqli_error($connect));
                    while ($item = $resHome->fetch_object()) :
                    ?>
                        <a class="btn social-icon mb-1" href="<?= $item->link_url ?>" target="_blank" rel="noopener noreferrer">
                            <i class="<?= $item->icon ?>"></i>
                        </a>
                    <?php endwhile; ?>
                </div>
            </div>

        </div>
    </div>

    <!-- Copyright -->
    <div class="container-fluid copyright">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; <a href="#">SMKN 1 TEMBARAK</a>, Semua Hak Dilindungi Undang-Undang.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    Didesain Oleh <a href="https://htmlcodex.com">Anas Adi Pratama</a><br />
                    Didistribusikan Oleh :
                    <a href="https://themewwagon.com" target="_blank">SMK Negeri Tembarak</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->

<!-- Back to Top -->
<a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

<!-- Styles -->
<style>
    .back-to-top {
        position: fixed;
        right: 30px;
        bottom: 30px;
        display: none;
        z-index: 999;
    }

    .btn-square {
        width: 40px;
        height: 40px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 18px;
        border-radius: 8px;
        background-color: #fff;
        color: #e63636ff;
        transition: background-color 0.3s, color 0.3s;
    }

    .btn-square:hover {
        background-color: #007bff;
        color: white;
    }

    /* ==== Sosial Media ==== */
    .social-icons {
        gap: 8px;
        /* Jarak antar ikon lebih rapat */
    }

    .social-icon {
        width: 60px;
        height: 60px;
        font-size: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #0d6efd;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .social-icon i {
        color: #ffffff !important;
    }

    .social-icon:hover {
        background-color: #0056b3;
        transform: translateY(-3px);
    }

    /* Responsif */
    @media (max-width: 800px) {
        .social-icons {
            flex-direction: row !important;
            flex-wrap: wrap;
            gap: 6px;
            /* rapat juga di mobile */
            margin-top: 3px;
        }

        .quick-links a {
            font-size: 15px;
        }
    }
</style>