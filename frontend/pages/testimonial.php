<?php
// ambil semua testimonial ke array terlebih dahulu
$qtesti = "SELECT * FROM testimonials";
$res = mysqli_query($connect, $qtesti) or die(mysqli_error($connect));

$testimonials = [];
while ($row = $res->fetch_object()) {
    $testimonials[] = $row;
}
$total = count($testimonials);
?>

<!-- TESTIMONI SECTION -->
<div class="testimoni-section py-5 position-relative" style="background-color:#0a1a3c; color:white; overflow:hidden;">
  <div class="container position-relative">
    <div class="text-center mx-auto mb-5" style="max-width: 500px;">
      <h1 class="display-6 fw-bold text-white">TESTIMONI</h1>
      <p class="text-light opacity-75">Apa kata mereka tentang kami</p>
    </div>

    <!-- Efek Fade Kiri & Kanan -->
    <div class="fade-overlay fade-left"></div>
    <div class="fade-overlay fade-right"></div>

    <!-- Swiper Container -->
    <div class="swiper mySwiper">
      <div class="swiper-wrapper">
        <?php
        if ($total === 0) {
            // fallback jika kosong
            echo '<div class="swiper-slide"><div class="card p-4 text-center">Belum ada testimoni</div></div>';
        } else {
            // Output slides sekali, lalu duplikat agar loop terlihat continuous
            // (duplikasi membantu ketika jumlah slide sedikit)
            for ($round = 0; $round < 2; $round++) {
                foreach ($testimonials as $item) {
                    ?>
                    <div class="swiper-slide">
                      <div class="card border-0 rounded-4 shadow-sm h-100 d-flex flex-column justify-content-between text-center" style="background:#10214f; color:#f8f9fa; height: 100%;">
                        <div class="card-body p-4">
                          <div class="mb-3">
                            <i class="bi bi-quote fs-1 text-info"></i>
                          </div>
                          <p class="fst-italic text-dark mb-3" style="min-height: 90px;">
                            “<?= htmlspecialchars($item->message) ?>”
                          </p>
                          <div class="d-inline-block mt-2">
                            <img src="../../storages/testimonials/<?= htmlspecialchars($item->image) ?>"
                              alt="<?= htmlspecialchars($item->name) ?>"
                              class="rounded-circle border border-3 border-white shadow"
                              style="width:90px; height:90px; object-fit:cover;">
                          </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 mt-3">
                          <h5 class="fw-bold mb-0 text-white"><?= htmlspecialchars($item->name) ?></h5>
                          <small class="text-info">
                            <?= htmlspecialchars($item->status) ?> |
                            <?php
                            $rating = (int)$item->rating;
                            for ($i = 1; $i <= 5; $i++) {
                                echo $i <= $rating
                                    ? '<i class="fas fa-star text-warning"></i>'
                                    : '<i class="far fa-star text-warning"></i>';
                            }
                            ?>
                          </small>
                        </div>
                      </div>
                    </div>
                    <?php
                }
            }
        }
        ?>
      </div>
    </div>
  </div>
</div>

<!-- Swiper & Icons (put these once per page) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

<!-- Swiper Init (continuous marquee) -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const swiper = new Swiper(".mySwiper", {
      slidesPerView: 3,
      spaceBetween: 30,
      loop: true,
      freeMode: true,               // free mode untuk gerak continuous
      freeModeMomentum: false,      // matikan momentum agar kecepatan konstan
      speed: 4000,                  // durasi perpindahan wrapper (besar = lebih lambat)
      autoplay: {
        delay: 0,                   // tanpa jeda
        disableOnInteraction: false,
        pauseOnMouseEnter: false,
      },
      allowTouchMove: false,        // nonaktifkan drag agar glide mulus
      breakpoints: {
        0: { slidesPerView: 1 },
        768: { slidesPerView: 2 },
        992: { slidesPerView: 3 },
      },
      on: {
        // pastikan timing function linear agar tidak berhenti di tiap slide
        init: function () {
          const wrapper = this.wrapperEl;
          wrapper.style.transitionTimingFunction = 'linear';
        }
      }
    });
  });
</script>

<!-- Style -->
<style>
  .swiper {
    width: 100%;
    padding-bottom: 50px;
  }

  .card {
    min-height: 350px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .card:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 20px rgba(255, 255, 255, 0.15);
  }

  /* Efek Fade Overlay */
  .fade-overlay {
    position: absolute;
    top: 0;
    width: 120px;
    height: 100%;
    z-index: 5;
    pointer-events: none;
  }

  .fade-left {
    left: 0;
    background: linear-gradient(to right, #0a1a3c 80%, transparent);
  }

  .fade-right {
    right: 0;
    background: linear-gradient(to left, #0a1a3c 80%, transparent);
  }

  /* pastikan wrapper linear */
  .swiper-wrapper {
    transition-timing-function: linear !important;
  }

  @media (max-width: 768px) {
    .fade-overlay {
      width: 60px;
    }
  }
</style>
