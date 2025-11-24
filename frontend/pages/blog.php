<?php
$qblog = "SELECT * FROM blogs LIMIT 4";
$resblog = mysqli_query($connect, $qblog) or die(mysqli_error($connect));
?>

<!-- News Section Start -->
<div class="container-fluid blog-section py-5">
    <div class="container py-5">
        <!-- Judul Utama -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h1 class="display-5 fw-bold text-white mb-1">Berita Terbaru</h1>
                <p class="text-light fs-5 mb-0">Kegiatan & Event SMK N TEMBARAK</p>
            </div>
            <a href="blog_detail.php" class="text-warning fw-semibold mt-2 mt-md-0">Lihat Selengkapnya &rarr;</a>
        </div><br><br>

        <!-- Card Grid -->
        <div class="row g-4">
            <?php while ($item = $resblog->fetch_object()): ?>
                <div class="col-md-3">
                    <div class="news-card shadow-lg position-relative overflow-hidden">
                        <!-- Gambar -->
                        <img src="../../storages/blogs/<?= $item->image ?>"
                            class="news-img"
                            alt="<?= htmlspecialchars($item->title) ?>">

                        <!-- Overlay Gradasi -->
                        <div class="news-overlay"></div>

                        <!-- Konten -->
                        <div class="news-content text-white text-center px-3 py-2">
                            <small class="text-uppercase fw-bolder d-block mb-2 custom-warning">
                                Kegiatan
                            </small>
                            <h5 class="fw-bold text-white mb-2"><?= substr($item->tittle, 0, 15) ?>..</h5>
                            <p class="small mb-0"><?= date('d F Y', strtotime($item->date)) ?></p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>

        </div>
    </div>
</div>

<!-- Styling -->
<style>
    a.text-warning {
        text-decoration: none;
        transition: color 0.3s ease;
    }

    a.text-warning:hover {
        color: #fff700;
        text-decoration: underline;
    }


    .blog-section {
        min-height: 420px;
        background: linear-gradient(135deg, #5bdbecd8, #0a58ca, #5bdbecd8);
        background-size: 450% 450%;
        animation: gradientBG 12s ease infinite;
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

    .news-card {
        height: 420px;
        border-radius: 18px;
        position: relative;
        overflow: hidden;
        cursor: pointer;
        transition: transform 0.35s ease, box-shadow 0.35s ease;
        width: 100%;
        display: block;
    }


    .news-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 18px 35px rgba(148, 147, 147, 0.25);
    }

    .custom-warning {
        color: #f9fd10ff !important;
        /* Warna kuning terang Bootstrap */
        font-weight: 1000;
        /* Extra bold */
        letter-spacing: 1px;
    }

    .news-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
        transition: transform 0.6s ease;
        position: absolute;
        top: 0;
        left: 0;
    }


    .news-card:hover .news-img {
        transform: scale(1.1);
    }

    .news-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(131, 129, 129, 0.75), rgba(126, 124, 124, 0.1));
        z-index: 1;
        opacity: 0.8;
        transition: opacity 0.4s ease;
    }

    .news-card:hover .news-overlay {
        opacity: 1;
    }

    .news-content {
        position: absolute;
        bottom: 25px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 2;
        width: 90%;
        transition: all 0.4s ease;
    }

    .news-card:hover .news-content {
        bottom: 35px;
    }

    .news-content h5 {
        font-size: 1.25rem;
    }

    .news-content p {
        font-size: 0.9rem;
        color: #f5f5f5;
    }

    @media (max-width: 768px) {
        .news-card {
            height: 300px;
        }
    }

    .news-content h5 {
        font-size: 1.05rem;
    }
</style>