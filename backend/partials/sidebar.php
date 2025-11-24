<!-- Sidebar Start -->
<aside class="left-sidebar shadow-sm">
    <div class="d-flex flex-column h-100">

        <!-- Logo / Header -->
        <div class="brand-logo text-center py-4 border-bottom bg-gradient sticky-top" style="background: linear-gradient(135deg, #0d6efd, #2a6efb); z-index: 10;">
            <?php
            $qabouts = "SELECT * FROM abouts LIMIT 1";
            $result = mysqli_query($connect, $qabouts) or die(mysqli_error($connect));
            $item = $result->fetch_object();
            ?>
            <a href="../dashboard/index.php" class="text-decoration-none text-white">
                <div class="d-flex flex-column align-items-center">
                    <div class="avatar-sm mb-2">
                        <img src="../../../storages/abouts/<?= $item->school_logo ?>"
                            alt="Logo Sekolah"
                            class="avatar-img rounded-circle shadow-sm border border-3 border-white"
                            style="width: 75px; height: 75px; object-fit: cover;">
                    </div>
                    <p class="mb-0 fw-bold fs-6"><?= $item->school_name ?></p>
                </div>
            </a>
        </div>

        <!-- Sidebar Navigation -->
        <nav class="sidebar-nav flex-grow-1 overflow-auto" data-simplebar>
            <ul id="sidebarnav" class="list-unstyled px-3 py-3">

                <!-- HOME -->
                <li class="nav-section-title mt-1 mb-2 text-uppercase small text-muted">
                    <i class="ti ti-home me-1 text-primary"></i> Beranda
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="../dashboard/index.php">
                        <i class="ti ti-dashboard me-2 text-primary"></i> Dashboard
                    </a>
                </li>

                <!-- MASTER DATA -->
                <li class="nav-section-title mt-4 mb-2 text-uppercase small text-muted">
                    <i class="ti ti-database me-1 text-success"></i> Data Master
                </li>

                <li class="sidebar-item"><a class="sidebar-link" href="../prestasi/index.php"><i class="ti ti-trophy me-2 text-warning"></i> Prestasi</a></li>
                <li class="sidebar-item"><a class="sidebar-link" href="../pengumuman/index.php"><i class="ti ti-bell me-2 text-danger"></i> Pengumuman</a></li>
                <li class="sidebar-item"><a class="sidebar-link" href="../blogs/index.php"><i class="ti ti-news me-2 text-info"></i> Blog</a></li>
                <li class="sidebar-item"><a class="sidebar-link" href="../contacs/index.php"><i class="ti ti-phone me-2 text-success"></i> Kontak</a></li>
                <li class="sidebar-item"><a class="sidebar-link" href="../extra/index.php"><i class="ti ti-activity me-2 text-secondary"></i> Ekstrakurikuler</a></li>
                <li class="sidebar-item"><a class="sidebar-link" href="../galeri/index.php"><i class="ti ti-photo me-2 text-danger"></i> Galeri</a></li>
                <li class="sidebar-item"><a class="sidebar-link" href="../major/index.php"><i class="ti ti-book me-2 text-primary"></i> Jurusan</a></li>
                <li class="sidebar-item"><a class="sidebar-link" href="../pesan/index.php"><i class="ti ti-mail me-2 text-warning"></i> Pesan</a></li>
                <li class="sidebar-item"><a class="sidebar-link" href="../socmeds/index.php"><i class="ti ti-brand-facebook me-2 text-info"></i> Media Sosial</a></li>
                <li class="sidebar-item"><a class="sidebar-link" href="../testimoni/index.php"><i class="ti ti-quote me-2 text-success"></i> Testimoni</a></li>

                <!-- ADMIN ONLY -->
                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <li class="sidebar-item"><a class="sidebar-link" href="../kepsek/index.php"><i class="bi bi-person-badge me-2 text-primary"></i> Kepala Sekolah</a></li>
                    <li class="sidebar-item"><a class="sidebar-link" href="../guru/index.php"><i class="ti ti-users me-2 text-success"></i> Guru</a></li>
                    <li class="sidebar-item"><a class="sidebar-link" href="../abouts/index.php"><i class="ti ti-info-circle me-2 text-secondary"></i> Tentang Sekolah</a></li>
                    <li class="sidebar-item"><a class="sidebar-link" href="../vimi/index.php"><i class="bi bi-rocket-takeoff me-2 text-warning"></i> Visi & Misi</a></li>
                    <li class="nav-section-title mt-4 mb-2 text-uppercase small text-muted border-top pt-3">
                        <i class="ti ti-user-cog me-1 text-danger"></i> Manajemen Pengguna
                    </li>
                    <li class="sidebar-item"><a class="sidebar-link" href="../User/index.php"><i class="ti ti-user me-2 text-info"></i> Pengguna</a></li>
                    <li class="sidebar-item"><a class="sidebar-link" href="../users_activiti/index.php"><i class="ti ti-clock me-2 text-danger"></i> Aktivitas Pengguna</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</aside>

<!-- Sidebar Styles -->
<style>
    /* Sidebar Layout */
    .left-sidebar {
        width: 250px;
        height: 100vh;
        position: fixed;
        top: 70px;
        left: 0;
        background: #fff;
        border-right: 1px solid #e5e5e5;
        z-index: 999;
        display: flex;
        flex-direction: column;
        transition: all 0.3s ease;
    }

    /* Section title */
    .nav-section-title {
        font-weight: 700;
        letter-spacing: 0.5px;
        opacity: 0.8;
    }

    /* Sidebar link style */
    .sidebar-link {
        display: flex;
        align-items: center;
        padding: 10px 14px;
        border-radius: 8px;
        color: #333;
        font-size: 0.94rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .sidebar-link i {
        font-size: 1.1rem;
        opacity: 0.8;
    }

    .sidebar-link:hover {
        background: #f0f5ff;
        color: #0d6efd;
        transform: translateX(3px);
    }

    /* Active state */
    .sidebar-link.active {
        background: #0d6efd;
        color: #fff !important;
        font-weight: 600;
        box-shadow: 0 2px 6px rgba(13, 110, 253, 0.3);
        transform: none;
    }

    /* Scrollbar style */
    [data-simplebar]::-webkit-scrollbar {
        width: 6px;
    }

    [data-simplebar]::-webkit-scrollbar-thumb {
        background-color: rgba(0, 0, 0, 0.15);
        border-radius: 10px;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .left-sidebar {
            left: -250px;
        }

        .left-sidebar.active {
            left: 0;
        }
    }
</style>
<!-- Sidebar End -->