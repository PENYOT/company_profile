<?php
include '../partials/header.php';
include '../partials/navbar.php';

$query = "SELECT * FROM majors";
$result = mysqli_query($connect, $query);
?>

<!-- Header Section -->
<header class="position-relative overflow-hidden text-white"
    style="background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
           min-height: 380px; display: flex; align-items: center; justify-content: center; text-align: center;">
    <div class="container position-relative z-1">
        <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInDown">Program Keahlian</h1>
        <p class="lead mb-4 animate__animated animate__fadeInUp">
            Temukan jurusan unggulan kami yang siap membentuk masa depanmu dengan keterampilan dan pengetahuan terbaik.
        </p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Jurusan</li>
            </ol>
        </nav>
    </div>
</header>

<!-- Jurusan Section -->
<section class="py-5" style="background: #f8fbff;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary display-6 animate__animated animate__fadeInUp">Jurusan Unggulan Kami</h2>
            <p class="text-muted">
                Pilih jurusan terbaik sesuai passion dan minatmu untuk masa depan yang gemilang.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            <?php $delay = 0.1;
            while ($jurusan = mysqli_fetch_object($result)) : ?>
                <div class="col-lg-4 col-md-6 wow animate__animated animate__fadeInUp" data-wow-delay="<?= $delay ?>s">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden h-100 hover-card">
                        <div class="position-relative">
                            <img src="../../storages/majors/<?= $jurusan->majors_image ?>"
                                alt="<?= htmlspecialchars($jurusan->majors_name) ?>"
                                class="card-img-top"
                                style="height: 240px; object-fit: cover;">
                            <div class="position-absolute top-0 start-0 w-100 h-100"
                                style="background: rgba(0, 0, 0, 0.35);"></div>
                            <h5 class="position-absolute bottom-0 start-0 m-3 text-white fw-bold">
                                <?= htmlspecialchars($jurusan->majors_name) ?>
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <p class="text-muted mb-3" style="font-size: 14px;">
                                <?= substr(strip_tags($jurusan->major_description), 0, 100) ?>...
                            </p>
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 45px; height: 45px;">
                                    <i class="bi bi-person-fill fs-5"></i>
                                </div>
                                <div class="ms-3">
                                    <small class="text-muted d-block">Kepala Jurusan</small>
                                    <strong class="text-dark"><?= htmlspecialchars($jurusan->head ?? 'Belum ditentukan') ?></strong>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 text-center py-3">
                            <a href="jurusan_detail.php?id=<?= $jurusan->id ?>"
                                class="btn btn-outline-primary rounded-pill px-4 py-2">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            <?php $delay += 0.1;
            endwhile; ?>
        </div>
    </div>
</section>

<!-- CSS -->
<style>
    /* Wave bottom shape */
    .custom-shape-divider-bottom-172567 {
        position: absolute;
        bottom: -1px;
        left: 0;
        width: 100%;
        overflow: hidden;
        line-height: 0;
    }

    .custom-shape-divider-bottom-172567 svg {
        position: relative;
        display: block;
        width: calc(139% + 1.3px);
        height: 80px;
    }

    .custom-shape-divider-bottom-172567 .shape-fill {
        fill: #f8fbff;
    }

    /* Card Hover Effect */
    .hover-card {
        transition: all 0.35s ease;
        background: #fff;
    }

    .hover-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .hover-card img {
        transition: transform 0.4s ease;
    }

    .hover-card:hover img {
        transform: scale(1.05);
    }

    @media (max-width: 768px) {
        header h1 {
            font-size: 2rem;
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