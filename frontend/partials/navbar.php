<?php
$qSocmeds = "  SELECT * FROM social_media ";
$resSodmeds = mysqli_query($connect, $qSocmeds) or die(mysqli_error($connect));

$current_page = basename($_SERVER['PHP_SELF']);
?>


<!-- Topbar Start -->
<div
    class="container-fluid bg-dark text-white-50 py-2 px-0 d-none d-lg-block">
    <div class="row gx-0 align-items-center">
        <div class="col-lg-7 px-5 text-start">
            <div class="h-100 d-inline-flex align-items-center me-4">
                
                <a href="https://api.whatsapp.com/send/?phone=6285727167740&text&type=phone_number&app_absent=0"><i class="fa fa-phone-alt me-2"></i></a>
                <small>(0293) 4903350</small>
            </div>
            <div class="h-100 d-inline-flex align-items-center me-4">
                <small class="far fa-envelope-open me-2"></small>
                <small>info@smkntembarak.sch.id</small>
            </div>
            <div class="h-100 d-inline-flex align-items-center me-4">
                <div class="bi bi-clock-fill"></div>
                <span id="datetime" class="ms-2"></span>
            </div>

            <script>
                // Fungsi update waktu
                function updateDateTime() {
                    const now = new Date();
                    const optionsDate = {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                    };
                    const date = now.toLocaleDateString('id-ID', optionsDate);
                    const time = now.toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                    });
                    document.getElementById('datetime').innerText = `${date} • ${time}`;
                }
                updateDateTime();
                setInterval(updateDateTime, 1000);
            </script>

        </div>
        <div class="col-lg-5 px-5 text-end">
            <?php
            while ($item = $resSodmeds->fetch_object()):
            ?>
                <div class="h-100 d-inline-flex align-items-center">
                    <a class="text-white-50 ms-4" href="<?= $item->link_url ?>"><i class="<?= $item->icon ?>"></i></a>
                </div>
            <?php
            endwhile;
            ?>
        </div>
    </div>
</div>
<!-- Topbar End -->

<?php
$qHome = "SELECT * FROM abouts LIMIT 1";
$resHome = mysqli_query($connect, $qHome) or die(mysqli_error($connect));
$item = $resHome->fetch_object();
?>

<!-- Navbar Start -->
<nav
    class="navbar navbar-expand-lg bg-white navbar-light sticky-top px-4 px-lg-5">
    <a href="index.html" class="navbar-brand d-flex align-items-center">
        <h1 class="m-0">
            <img
                class="img-fluid me-3"
                src="../../storages/abouts/<?= $item->school_logo ?>"
                alt="" /><?= $item->school_name ?>
        </h1>
    </a>
    <button
        type="button"
        class="navbar-toggler"
        data-bs-toggle="collapse"
        data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav mx-auto bg-light rounded pe-4 py-3 py-lg-0" id="navbarMenu">
            <a href="../pages/index.php" class="nav-item nav-link <?= $current_page == 'index.php' ? 'active' : '' ?>">Beranda</a>

            <div class="nav-item dropdown">
                <a href="../action/about.php" class="nav-link dropdown-toggle <?= $current_page == 'about.php' ? 'active' : '' ?>" data-bs-toggle="dropdown">Profil</a>
                <div class="dropdown-menu bg-light border-0 m-0">
                    <a href="../pages/kepsek.php" class="dropdown-item">Sambutan Kepala Sekolah</a>
                    <a href="../action/about.php#sejarah" class="dropdown-item">Sejarah SMK</a>
                    <a href="../action/about.php#vimi" class="dropdown-item">Visi Misi</a>
                    <a href="../action/about.php#kepsek" class="dropdown-item">Kepala Sekolah</a>
                    <a href="../action/about.php#guru" class="dropdown-item">Guru</a>
                </div>
            </div>

            <a href="../pages/blog_detail.php" class="nav-item nav-link <?= $current_page == 'blog_detail.php' ? 'active' : '' ?>">Berita</a>
            <a href="../pages/detail_jurusan.php" class="nav-item nav-link <?= $current_page == 'detail_jurusan.php' ? 'active' : '' ?>">Program Keahlian</a>

            <div class="nav-item dropdown">
                <a href="../pages/galeri.php" class="nav-link dropdown-toggle <?= $current_page == 'galeri.php' || $current_page == 'testimonial_detail.php' ? 'active' : '' ?>" data-bs-toggle="dropdown">Galeri</a>
                <div class="dropdown-menu bg-light border-0 m-0">
                    <a href="../pages/galeri.php" class="dropdown-item">Galeri</a>
                    <a href="../pages/testimonial_detail.php" class="dropdown-item">Testimoni</a>
                    <a href="../pages/prestasi.php" class="dropdown-item">Prestasi</a>
                </div>
            </div>

            <a href="../pages/contact.php" class="nav-item nav-link <?= $current_page == 'contact.php' ? 'active' : '' ?>">Hubungi Kami</a>

        </div>
    </div>
</nav>


<!-- Navbar End -->