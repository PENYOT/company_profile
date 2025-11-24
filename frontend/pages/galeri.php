<?php
include '../partials/header.php';
include '../partials/navbar.php';

$qtesti = "SELECT * FROM galleries ORDER BY id DESC";
$resTesti = mysqli_query($connect, $qtesti) or die(mysqli_error($connect));
?>

<!-- Page Header Start -->
<div class="container-fluid page-header py-4 mb-3 wow fadeIn" data-wow-delay="0.1s">
    <div class="container">
        <h1 class="display-4 animated slideInDown mb-4">Detail Galeri Terbaru</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Galeri -->
<div class="container py-5">
    <div class="text-center mx-auto mb-4" style="max-width: 900px;">
        <h1 class="fw-bold mb-3">Galeri</h1>
        <p class="lead text-secondary">
            Jelajahi momen-momen terbaik dan kenangan indah kami dalam koleksi galeri terbaru ini.
            Setiap gambar bercerita tentang perjalanan dan inspirasi yang ingin kami bagikan kepada Anda.
        </p>
    </div><br><br>  

    <div class="row g-4">
        <?php while ($item = $resTesti->fetch_object()): ?>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div
                    class="card testimonial-card shadow-sm border-0 text-center p-2 h-100"
                    data-bs-toggle="modal"
                    data-bs-target="#testimonialModal"
                    data-tittle="<?= htmlspecialchars($item->tittle) ?>"
                    data-date="<?= htmlspecialchars($item->date) ?>"
                    data-author="<?= htmlspecialchars($item->author) ?>"
                    data-description="<?= htmlspecialchars($item->description) ?>"
                    data-image="../../storages/galeri/<?= $item->image ?>">
                    <img
                        src="../../storages/galeri/<?= $item->image ?>"
                        class="testimonial-img mx-auto d-block shadow-sm"
                        alt="<?= htmlspecialchars($item->tittle) ?>" />
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="testimonialModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 bg-transparent shadow-none position-relative">
            <button type="button" class="btn-close position-absolute top-0 end-0 m-3 bg-light rounded-circle"
                data-bs-dismiss="modal" aria-label="Tutup"></button>
            <div class="modal-body p-0 d-flex justify-content-center align-items-center">
                <img id="modalImage" class="gallery-full-image shadow-lg" alt="Gallery Image" />
            </div>
        </div>
    </div>
</div>

<!-- Styling -->
<style>
    /* Grid Gambar Kotak */
    .testimonial-img {
        width: 100%;
        aspect-ratio: 1 / 1;
        object-fit: cover;
        border-radius: 12px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .testimonial-img:hover {
        transform: scale(1.03);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    /* Modal Tampilan Penuh */
    .gallery-full-image {
        width: auto;
        max-width: 90vw;
        max-height: 90vh;
        border-radius: 12px;
        object-fit: contain;
        transition: transform 0.3s ease;
    }

    .gallery-full-image:hover {
        transform: scale(1.02);
    }

    .modal-content {
        background: rgba(0, 0, 0, 0.85);
        border-radius: 12px;
        animation: fadeInZoom 0.3s ease-in-out;
    }

    @keyframes fadeInZoom {
        from {
            opacity: 0;
            transform: scale(0.95);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .btn-close {
        z-index: 10;
    }
</style>

<!-- Script -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const cards = document.querySelectorAll(".testimonial-card");
        cards.forEach(card => {
            card.addEventListener("click", () => {
                const image = card.getAttribute("data-image");
                const modalImage = document.getElementById("modalImage");
                modalImage.src = image;
                modalImage.alt = card.getAttribute("data-tittle");
            });
        });
    });
</script>

<?php
include '../partials/footer.php';
include '../partials/script.php';
?>