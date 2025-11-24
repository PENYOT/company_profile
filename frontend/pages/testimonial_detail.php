<?php
include '../partials/header.php';
include '../partials/navbar.php';

$qtesti = "SELECT * FROM testimonials";
$resTesti = mysqli_query($connect, $qtesti) or die(mysqli_error($connect));
?>

<!-- Page Header Start -->
<div class="container-fluid page-header py-4 mb-3 wow fadeIn"
    data-wow-delay="0.1s">
    <div class="container ">
        <h1 class="display-4 animated slideInDown mb-4">Detail Testimonial</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="./testimonial.php">Testimoni</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<div class="container py-5">
    <div class="text-center mx-auto mb-5" style="max-width: 500px">
        <h1 class="display-6">Testimoni</h1>
    </div>

    <div class="row g-4">
        <?php while ($item = $resTesti->fetch_object()): ?>
            <div class="col-md-4">
                <div class="card testimonial-card shadow border-0 text-center p-3 h-100"
                    data-bs-toggle="modal"
                    data-bs-target="#testimonialModal"
                    data-name="<?= htmlspecialchars($item->name) ?>"
                    data-status="<?= htmlspecialchars($item->status) ?>"
                    data-rating="<?= $item->rating ?>"
                    data-message="<?= htmlspecialchars($item->message) ?>"
                    data-image="../../storages/testimonials/<?= $item->image ?>">

                    <img src="../../storages/testimonials/<?= $item->image ?>"
                        class="rounded-circle mx-auto d-block mb-3 testimonial-img"
                        alt="<?= $item->name ?>">

                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($item->name) ?></h5>
                    <small class="text-muted"><?= htmlspecialchars($item->status) ?></small>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>
<div class="modal fade" id="testimonialModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="modalName"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body text-center">
                <img id="modalImage" class="rounded-circle mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                <p class="text-muted" id="modalStatus"></p>
                <p class="fs-5 fst-italic">"<span id="modalMessage"></span>"</p>
                <p>⭐ <span id="modalRating"></span></p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const testimonialCards = document.querySelectorAll(".testimonial-card");

        testimonialCards.forEach(card => {
            card.addEventListener("click", () => {
                const name = card.getAttribute("data-name");
                const status = card.getAttribute("data-status");
                const message = card.getAttribute("data-message");
                const rating = card.getAttribute("data-rating");
                const image = card.getAttribute("data-image");

                document.getElementById("modalName").textContent = name;
                document.getElementById("modalStatus").textContent = status;
                document.getElementById("modalMessage").textContent = message;
                document.getElementById("modalRating").textContent = rating;
                document.getElementById("modalImage").src = image;
            });
        });
    });
</script>

<style>
    .testimonial-img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border: 3px solid #ddd;
    }

    .testimonial-card {
        cursor: pointer;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .testimonial-card:hover {
        transform: scale(1.03);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
</style>

<?php
include '../partials/footer.php';
include '../partials/script.php';
?>