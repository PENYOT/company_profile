<!-- Header Start -->
<header class="app-header">
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top px-4 py-2">
    <div class="d-flex align-items-center">
      <!-- Toggle sidebar (mobile) -->
      <a class="nav-link d-block d-xl-none me-3 text-secondary" id="headerCollapse" href="javascript:void(0)">
        <i class="ti ti-menu-2 fs-4"></i>
      </a>
      <a href="#" class="navbar-brand fw-bold text-primary">Dashboard</a>
    </div>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-center">

        <!-- Notifikasi -->
        <li class="nav-item dropdown me-3 position-relative">
          <a class="nav-link position-relative dropdown-toggle" href="#" id="dropNotif" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-bell fs-5"></i>
            <span class="badge bg-danger rounded-pill badge-notif">
              <?php
              $qNotif = mysqli_query($connect, "SELECT COUNT(*) as total FROM message");
              $notif = mysqli_fetch_assoc($qNotif);
              echo $notif['total'];
              ?>
            </span>
          </a>

          <ul class="dropdown-menu dropdown-menu-end p-0 border-0 shadow-sm rounded-3" aria-labelledby="dropNotif" style="width: 300px;">
            <li class="p-3 border-bottom bg-light">
              <h6 class="mb-0 fw-semibold">Notifikasi Terbaru</h6>
            </li>
            <li>
              <div class="message-body" style="max-height: 260px; overflow-y: auto;">
                <?php
                $qMessages = mysqli_query($connect, "SELECT * FROM message ORDER BY created_at DESC LIMIT 5");
                while ($msg = mysqli_fetch_assoc($qMessages)) { ?>
                  <a href="../../action/pesan/show.php?id=<?= $msg['id'] ?>" class="dropdown-item d-flex align-items-start gap-2 py-2">
                    <i class="bi bi-envelope text-primary mt-1"></i>
                    <div class="flex-grow-1">
                      <div class="fw-semibold text-truncate" style="max-width: 200px;">
                        <?= htmlspecialchars($msg['subject']) ?>
                      </div>
                      <small class="text-muted d-block"><?= date("d M Y, H:i", strtotime($msg['created_at'])) ?></small>
                    </div>
                  </a>
                <?php } ?>
              </div>
            </li>
            <li class="text-center border-top py-2 bg-light">
              <a href="../pesan/index.php" class="text-primary fw-semibold text-decoration-none">Lihat Semua</a>
            </li>
          </ul>
        </li>

        <!-- User Dropdown -->
        <?php
        $userId = $_SESSION['user_id'] ?? null;


        if ($userId) {
          // Query ambil user berdasarkan id
          $query = "SELECT * FROM users WHERE id = '$userId'";
          $result = mysqli_query($connect, $query) or die(mysqli_error($connect));
          $item = mysqli_fetch_object($result);
        } else {
          $item = null; // fallback supaya tidak error di HTML
        }
        ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-secondary d-flex align-items-center" href="#" id="dropUser" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle fs-4 me-2"></i>
            <span class="d-none d-sm-inline fw-semibold">
              <?= htmlspecialchars($item->name) ?>
            </span>
          </a>

          <ul class="dropdown-menu dropdown-menu-end shadow-sm rounded-3 p-2" aria-labelledby="dropUser">
            <li class="px-3 py-2 border-bottom">
              <div class="fw-semibold"><?= htmlspecialchars($item->name) ?></div>
              <small class="text-muted"><?= htmlspecialchars($item->email) ?></small><br>
              <span class="badge bg-primary mt-1"><?= strtoupper($item->role) ?></span>
            </li>
            <li>
              <a href="../pages/dashboard/index.php" class="dropdown-item d-flex align-items-center gap-2 py-2">
                <i class="ti ti-user fs-6 text-primary"></i>
                <span>Profil Saya</span>
              </a>
            </li>
            <li>
              <a href="../pages/User/index.php" class="dropdown-item d-flex align-items-center gap-2 py-2">
                <i class="ti ti-mail fs-6 text-primary"></i>
                <span>Akun Saya</span>
              </a>
            </li>
            <li>
              <a href="../../frontend/pages/index.php" class="dropdown-item d-flex align-items-center gap-2 py-2">
                <i class="ti ti-list-check fs-6 text-primary"></i>
                <span>Tugas Saya</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li>
              <a href="../auth/logout.php" class="btn btn-outline-primary mx-2 w-100">Logout</a>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </nav>
</header>
<!-- Header End -->

<!-- Styling -->
<style>
  body {
    padding-top: 80px;
    background-color: #f8f9fa;
  }

  .badge-notif {
    position: absolute;
    top: 5px;
    right: 8px;
    font-size: 0.65rem;
    padding: 2px 5px;
  }

  .dropdown-menu::-webkit-scrollbar {
    width: 5px;
  }

  .dropdown-menu::-webkit-scrollbar-thumb {
    background-color: #ccc;
    border-radius: 10px;
  }

  .dropdown-item:hover {
    background-color: #f1f5ff;
  }
</style>

<!-- Pastikan Bootstrap JS aktif -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>