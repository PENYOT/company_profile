<?php
include '../partials/header.php';
include '../partials/navbar.php';
?>

<!-- PROFIL KEPALA SEKOLAH -->
<div class="container-fluid py-5" id="kepsek" style="background: #f8fbff;">
  <div class="container py-5">
    <div class="text-center mx-auto mb-5" style="max-width: 700px;">
      <h1 class="fw-bold text-primary">PROFIL KEPALA SEKOLAH</h1>
      <p class="text-secondary fst-italic">
        "Dengan kepemimpinan yang bijak, kepala sekolah membawa sekolah menuju masa depan yang lebih baik."
      </p>
      <hr class="mx-auto mt-3 mb-4" style="width: 120px; height: 3px; background-color: #0d6efd; border: none;">
    </div>

    <?php while ($kepsek = $resKepsek->fetch_object()): ?>
      <div class="row align-items-center g-5">
        <!-- Foto Kepala Sekolah -->
        <div class="col-lg-4 col-md-5 text-center">
          <img src="../../storages/kepsek/<?= $kepsek->headmaster_photo ?>"
               alt="<?= htmlspecialchars($kepsek->headmaster_name) ?>"
               class="img-fluid rounded-4 shadow"
               style="max-height: 400px; object-fit: cover;">
        </div>

        <!-- Biodata dan Deskripsi -->
        <div class="col-lg-8 col-md-7">
          <h3 class="fw-bold text-dark mb-3"><?= htmlspecialchars($kepsek->headmaster_name) ?></h3>
          <h5 class="text-primary mb-4"><?= htmlspecialchars($kepsek->major) ?></h5>
          <p class="fst-italic text-secondary mb-4">
            <?= nl2br(htmlspecialchars($kepsek->description ?? 'Kepala sekolah yang berdedikasi untuk kemajuan pendidikan dan pengembangan karakter siswa.')) ?>
          </p>

          <div class="row g-3">
            <div class="col-md-6">
              <ul class="list-unstyled">
                <li><strong>📅 Masa Jabatan:</strong> <?= htmlspecialchars($kepsek->period ?? '—') ?></li>
                <li><strong>📧 Email:</strong> <?= htmlspecialchars($kepsek->email ?? '—') ?></li>
                <li><strong>📍 Lokasi:</strong> SMK Negeri Tembarak</li>
              </ul>
            </div>
            <div class="col-md-6">
              <ul class="list-unstyled">
                <li><strong>🎓 Pendidikan:</strong> <?= htmlspecialchars($kepsek->education ?? '—') ?></li>
                <li><strong>📞 Kontak:</strong> <?= htmlspecialchars($kepsek->phone ?? '—') ?></li>
                <li><strong>🌐 Website:</strong> <a href="<?= htmlspecialchars($kepsek->website ?? '#') ?>" target="_blank" class="text-decoration-none text-primary"><?= htmlspecialchars($kepsek->website ?? '-') ?></a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- Styling tambahan -->
<style>
  #kepsek h3, #kepsek h5 {
    letter-spacing: 0.5px;
  }

  #kepsek ul li {
    margin-bottom: 8px;
    color: #333;
  }

  #kepsek img {
    border: 6px solid #fff;
  }

  #kepsek a:hover {
    text-decoration: underline;
  }
</style>

<?php
include '../partials/footer.php';
include '../partials/script.php';
?>