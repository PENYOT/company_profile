<?php
include '../partials/header.php';
include '../partials/navbar.php';

$query = "SELECT * FROM achievements ORDER BY date DESC";
$result = mysqli_query($connect, $query);
?>

<!-- Page Header -->
<div class="container-fluid page-header py-5 mb-3 text-white wow fadeIn" data-wow-delay="0.1s"
  style="background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);">
  <div class="container py-5 text-center">
    <h1 class="display-4 fw-bold animated slideInDown mb-3">Prestasi Sekolah</h1>
    <nav aria-label="breadcrumb animated slideInDown">
      <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Home</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">Prestasi</li>
      </ol>
    </nav>
  </div>
</div>

<!-- Prestasi Section -->
<section class="py-5 position-relative" style="background: url('../assets/img/wave-blue.svg') no-repeat center bottom; background-size: cover;">
  <div class="container">
    <div class="text-center mb-5">
      <h1 class="fw-bold text-primary display-5">Prestasi Kami</h1>
      <p class="text-muted mx-auto" style="max-width: 700px;">
        Berbagai pencapaian luar biasa yang diraih oleh siswa, guru, dan sekolah kami dalam berbagai bidang.
      </p>
    </div>

    <div class="row g-5 justify-content-center">
      <?php
      $delay = 0.1;
      while ($item = mysqli_fetch_object($result)) :
      ?>
        <div class="col-lg-3 col-md-4 col-sm-8 wow animate__animated animate__fadeInUp" data-wow-delay="<?= $delay ?>s">
          <div class="card border-0 shadow-lg rounded-4 overflow-hidden h-100 achievement-card">
            <div class="position-relative">
              <img src="../../storages/prestasi/<?= $item->image ?>"
                alt="<?= $item->tittle ?>"
                class="img-fluid w-100"
                style="height: 260px; object-fit: cover;">
            </div>
            <div class="card-body text-center p-4">
              <h5 class="fw-bold text-dark mb-1"><?= $item->tittle ?></h5>
              <p class="text-muted mb-1" style="font-size: 14px;">🏆 <?= $item->author ?></p>
              <p class="text-muted small mb-2"><?= date('d M Y', strtotime($item->date)) ?></p>
              <p class="text-muted" style="font-size: 14px;">
                <?= substr(strip_tags($item->description), 0, 80) ?>...
              </p>
              <button class="btn btn-sm btn-outline-primary mt-2 rounded-pill"
                data-bs-toggle="modal"
                data-bs-target="#achievementModal<?= $item->id ?>">
                Lihat Detail
              </button>
            </div>
          </div>
        </div>

        <!-- Modal Detail -->
        <div class="modal fade" id="achievementModal<?= $item->id ?>" tabindex="-1" aria-labelledby="achievementModalLabel<?= $item->id ?>" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title fw-bold"><?= $item->tittle ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <div class="modal-body">
                <img src="../../storages/prestasi/<?= $item->image ?>"
                  alt="<?= $item->tittle ?>"
                  class="img-fluid rounded mb-5"
                  style="max-height: 800px; object-fit: cover;">
                <p class="text-muted small mb-2">
                  👤 <?= $item->author ?> | 📅 <?= date('d M Y', strtotime($item->date)) ?>
                </p>
                <p><?= nl2br($item->description) ?></p>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
              </div>
            </div>
          </div>
        </div>

      <?php
        $delay += 0.1;
      endwhile;
      ?>
    </div>
  </div>
</section>

<!-- CSS tambahan -->
<style>
  .achievement-card {
    background: #fff;
    transition: all 0.4s ease;
    border-radius: 20px;
  }

  .achievement-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
  }

  .wow {
    visibility: hidden;
  }

  body {
    background-color: #f8faff;
  }
</style>

<!-- WOW.js & Animate.css -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
<script>
  new WOW().init();
</script>

<?php
include '../partials/footer.php';
include '../partials/script.php';
?>