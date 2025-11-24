<?php
include '../partials/header.php';
include '../partials/navbar.php';

$id = $_GET['id'];
$query = "SELECT * FROM majors WHERE id = $id";
$result = mysqli_query($connect, $query);
$jurusan = mysqli_fetch_object($result);
?>

<div class="container-fluid py-5" style="background-color: #e3f2fd;">
    <!-- Page Header -->
    <div class="container-fluid page-header py-4 mb-3 wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <h1 class="display-4 fw-bold text-primary animated slideInDown mb-4">Detail Program Keahlian</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="detail_jurusan.php">Jurusan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Content -->
    <div class="container">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden mx-auto" style="max-width: 1300px;">

            <!-- Gambar -->
            <div class="position-relative overflow-hidden responsive-image">
                <img
                    src="../../storages/majors/<?= htmlspecialchars($jurusan->majors_image) ?>"
                    alt="<?= htmlspecialchars($jurusan->majors_name) ?>"
                    class="w-100 h-100"
                    style="object-fit: cover; object-position: center;">
                <div class="position-absolute top-0 start-0 w-100 h-100"
                    style="background: linear-gradient(to bottom right, rgba(0,0,0,0.35), rgba(0,0,0,0.15));">
                </div>
                <div class="position-absolute bottom-0 start-0 w-100 p-4"
                    style="background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);">
                    <h2 class="text-white fw-bold mb-1"><?= htmlspecialchars($jurusan->majors_name) ?></h2>
                    <p class="text-light mb-0 fs-5">Program Keahlian Unggulan Sekolah</p>
                </div>
            </div>

            <!-- Isi Card -->
            <div class="card-body p-5 bg-white">
                <div class="mb-4">
                    <h4 class="fw-bold text-primary mb-3">Tentang Program Keahlian</h4>
                    <p class="fs-5 text-muted lh-lg">
                        <?= nl2br(htmlspecialchars($jurusan->major_description)) ?>
                    </p>
                </div>

                <!-- Kepala Jurusan -->
                <div class="bg-light rounded-4 p-4 mb-5 shadow-sm">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                            style="width: 70px; height: 70px; font-size: 28px;">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-primary">Kepala Program Keahlian</h5>
                            <p class="mb-0 fs-5 fw-semibold">
                                <?= htmlspecialchars($jurusan->head ?? 'Data belum tersedia') ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tombol Kembali -->
                <div class="text-center">
                    <a href="detail_jurusan.php" class="btn btn-primary btn-lg rounded-pill px-5 py-3 shadow-sm">
                        <i class="bi bi-arrow-left-circle me-2"></i> Kembali ke Daftar Jurusan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS Responsif -->
<style>
    .responsive-image {
        height: 500px;
    }

    @media (max-width: 992px) {
        .responsive-image {
            height: 400px;
        }
    }

    @media (max-width: 576px) {
        .responsive-image {
            height: 280px;
        }
    }
</style>

<?php
include '../partials/footer.php';
include '../partials/script.php';
?>