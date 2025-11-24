<?php
include '../partials/header.php';
include '../partials/navbar.php';
?>

<!-- Header dengan background gradasi -->
<header class="position-relative overflow-hidden text-white"
    style="background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
           min-height: 380px; display: flex; align-items: center; justify-content: center;">

    <div class="container text-center position-relative z-1">
        <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInDown">Hubungi Kami</h1>
        <p class="lead mb-4 animate__animated animate__fadeInUp">
            Kami siap membantu! Silakan kirim pesan, saran, atau pertanyaan Anda di bawah ini.
        </p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Hubungi Kami</li>
            </ol>
        </nav>
    </div>
</header>

<!-- Contact Section -->
<section class="py-5" style="background: #f8fbff;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary display-6 animate__animated animate__fadeInUp">Hubungi Kami</h2>
            <p class="text-muted">Jangan ragu untuk menghubungi kami. Kami senang menerima pesan dari Anda!</p>
        </div>

        <div class="row g-4 align-items-stretch">
            <!-- Form -->
            <div class="col-lg-6 col-md-12 d-flex">
                <div class="card shadow-lg border-0 rounded-4 p-4 w-100 wow animate__animated animate__fadeInLeft">
                    <form action="../action/contact/store.php" method="post">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="name" id="name" placeholder="Nama" required>
                            <label for="name">Nama Lengkap</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" name="email" id="email" placeholder="Email" required>
                            <label for="email">Alamat Email</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="telephone" id="telephone" placeholder="Nomor Telepon">
                            <label for="telephone">Nomor Telepon</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="subject" id="subject" placeholder="Subjek" required>
                            <label for="subject">Subjek</label>
                        </div>
                        <div class="form-floating mb-4">
                            <textarea class="form-control" name="message" id="message" placeholder="Pesan Anda" style="height: 120px" required></textarea>
                            <label for="message">Pesan</label>
                        </div>
                        <button class="btn btn-primary w-100 py-2 rounded-pill fw-semibold shadow-sm" type="submit" name="tombol">
                            <i class="bi bi-send me-2"></i>Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Map -->
            <div class="col-lg-6 col-md-12 d-flex">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden w-100 wow animate__animated animate__fadeInRight">
                    <iframe
                        src="https://maps.google.com/maps?q=SMKN%20Tembarak&t=&z=15&ie=UTF8&iwloc=&output=embed"
                        width="100%"
                        height="100%"
                        style="border:0; min-height:450px;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CSS Tambahan -->
<style>
    .form-control:focus {
        border-color: #4facfe;
        box-shadow: 0 0 0 0.2rem rgba(79, 172, 254, 0.25);
    }

    .btn-primary {
        background: linear-gradient(135deg, #4facfe, #00f2fe);
        border: none;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #3b8dff, #00c4ff);
        transform: translateY(-2px);
    }

    .card {
        transition: all 0.4s ease;
        height: 100%;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    @media (max-width: 991px) {
        .card {
            margin-bottom: 1.5rem;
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