<?php
include '../partials/header.php';
include '../partials/navbar.php';

$qHome = "SELECT * FROM abouts";
$resHome = mysqli_query($connect, $qHome) or die(mysqli_error($connect));
$item = $resHome->fetch_object();
?>

<head>
  <meta charset="UTF-8" />
  <title>Profil Sekolah</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Base styles for the entire body */
    body {
      margin: 0;
      padding: 0;
      background-color: #0d6efd;
      /* background biru Bootstrap */
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #212529;
    }

    /* Container pembungkus header dan about */
    .container-profile {
      max-width: 1100px;
      margin: 40px auto 80px;
      /* Membuat latar putih dengan rounded dan shadow */
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
      overflow: hidden;
    }

    /* Bagian header */
    .header-center {
      text-align: center;
      padding: 50px 30px 30px;
      background-color: #0d6efd;
      color: #ffc107;
      border-top-left-radius: 20px;
      border-top-right-radius: 20px;
      box-shadow: inset 0 -5px 10px rgba(255, 193, 7, 0.6);
    }

    .header-center h2 {
      font-weight: 700;
      font-size: 2rem;
      margin-bottom: 0.3rem;
      color: #ffc107;
      letter-spacing: 2px;
      text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
    }

    .header-center h1 {
      font-weight: 900;
      font-size: 3rem;
      color: #fff;
      margin-bottom: 20px;
      text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
    }

    .logo-sekolah {
      max-width: 120px;
      margin-bottom: 20px;
      filter: drop-shadow(0 0 10px rgba(255, 193, 7, 0.9));
      transition: transform 0.3s ease;
    }

    .logo-sekolah:hover {
      transform: scale(1.1);
    }

    .header-center h4 {
      font-weight: 700;
      font-size: 1.4rem;
      margin-bottom: 15px;
      color: #fff8c4;
    }

    .header-center p {
      font-size: 1.1rem;
      max-width: 750px;
      margin: 0 auto 30px;
      color: #f0e68c;
      line-height: 1.6;
    }

    /* Bagian about, menyatu tapi warna putih */
    .about-section {
      padding: 40px 30px 60px;
      background: #fff;
      color: #212529;
      border-bottom-left-radius: 20px;
      border-bottom-right-radius: 20px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
      display: flex;
      gap: 40px;
      align-items: center;
      flex-wrap: wrap;
    }

    .about-image {
      flex: 1 1 400px;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      max-height: 420px;
    }

    .about-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 15px;
      transition: transform 0.5s ease;
    }

    .about-image img:hover {
      transform: scale(1.1);
    }

    .about-text {
      flex: 1 1 400px;
      font-size: 1.1rem;
      line-height: 1.6;
      color: #212529;
    }

    .about-text h2 {
      color: #0d6efd;
      font-weight: 700;
      margin-bottom: 20px;
      border-bottom: 3px solid #0d6efd;
      display: inline-block;
      padding-bottom: 5px;
    }

    .about-text ul {
      list-style: none;
      padding-left: 0;
      margin-bottom: 20px;
    }

    .about-text ul li {
      margin-bottom: 10px;
      position: relative;
      padding-left: 25px;
      color: #0d6efd;
      font-weight: 600;
    }

    .about-text ul li::before {
      content: "✓";
      color: #198754;
      /* hijau */
      font-weight: bold;
      position: absolute;
      left: 0;
      top: 0;
    }

    .about-text strong {
      color: #dc3545;
      font-weight: 700;
    }

    /* Responsive untuk layar kecil */
    @media (max-width: 768px) {
      .about-section {
        flex-direction: column;
        padding: 30px 20px 40px;
      }

      .about-image,
      .about-text {
        flex: 1 1 100%;
      }
    }


    /* --- TEAM SECTION --- */
    .team-section {
      padding: 80px 15px;
      /* Increase padding for separation */
      /* Removed the fixed blue background to use the seamless gradient */
    }

    .team-section .container {
      /* Text color remains white for contrast with the gradient background */
    }

    .team-section h1 {
      font-weight: 900 !important;
      color: #ffc107;
      /* Use the same yellow for a unified theme */
      text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
    }

    .team-section p {
      font-size: 1.1rem;
      color: #f0f0f0;
    }

    .team-item {
      background-color: rgba(255, 255, 255, 0.95) !important;
      /* Slightly transparent white/light for the cards */
      color: #212529;
      /* Dark text on light card */
      border-radius: 15px !important;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      overflow: hidden;
    }

    .team-item:hover {
      transform: translateY(-10px);
      /* Lift card on hover */
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
    }

    .team-img {
      overflow: hidden;
    }

    .team-img img {
      /* Ensure image scales properly within its container */
      height: 350px !important;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .team-item:hover .team-img img {
      transform: scale(1.05);
    }


    .team-overlay {
      background-color: rgba(13, 110, 253, 0.7) !important;
      /* Use a primary blue overlay */
      opacity: 0;
      transition: all 0.3s ease-in-out;
      display: flex;
      /* Ensure content is centered */
      align-items: center;
      justify-content: center;
    }

    .team-item:hover .team-overlay {
      opacity: 1 !important;
    }

    .team-overlay p {
      font-size: 1.2rem;
      font-weight: bold;
      color: white;
      text-align: center;
      margin-bottom: 0;
    }

    /* Responsive */
    @media (max-width: 991.98px) {
      .about-section {
        padding: 40px 15px;
      }
    }

    .visi-misi-section {
      background-color: #0d6efd;
      /* Bootstrap primary blue */
      color: #fff;
    }

    .visi-misi-container h2 {
      letter-spacing: 1px;
      text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
    }

    .visi-misi-container ol li {
      margin-bottom: 12px;
      line-height: 1.6;
    }
  </style>
</head>

<body>

  <div class="container-profile" id="sejarah">
    <div class="header-center">
      <h2>PROFIL SEKOLAH</h2>
      <h1><?= $item->school_name ?></h1>
      <img src="../../storages/abouts/<?= $item->school_logo ?>" class="logo-sekolah" alt="Logo Sekolah" />
      <h4>SEJARAH SINGKAT</h4>
      <p><?= $item->school_description ?></p>
    </div>

    <section class="about-section">
      <div class="about-image">
        <img src="../../storages/abouts/<?= $item->school_banner ?>" alt="Foto Sekolah" />
      </div>

      <div class="about-text">
        <h2>Informasi Sekolah</h2>
        <p>SMK Negeri Tembarak memberikan kesempatan kepada lulusan SMP/MTs dan yang sederajat untuk melanjutkan sekolah di SMK Negeri Tembarak. Adapun program keahlian yang dibuka adalah:</p>
        <ul>
          <?php
          $qMajors = "SELECT * FROM majors";
          $resMajors = mysqli_query($connect, $qMajors) or die(mysqli_error($connect));
          while ($major = $resMajors->fetch_object()):
          ?>
            <li><?= $major->majors_name ?></li>
          <?php endwhile; ?>
        </ul>
        <p>SMK Negeri Tembarak memiliki nilai akreditasi <strong>A</strong>.</p>
      </div>
    </section>
  </div>

  <?php
  $qvimi = "SELECT * FROM vimi";
  $resVimi = mysqli_query($connect, $qvimi) or die(mysqli_error($connect));
  $vimi = $resVimi->fetch_object();

  // Pecah misi berdasarkan baris baru (\n)
  $misiList = preg_split('/\r\n|\r|\n/', $vimi->misi);
  ?>

  <section class="visi-misi-section px-4 py-5" id="vimi">
    <div class="visi-misi-container text-center">
      <div class="row justify-content-center">
        <div class="col-lg-10 bg-white rounded shadow py-4 px-3">
          <h2 class="fw-bold text-primary mb-4">VISI</h2>
          <div class="bg-primary text-white rounded px-3 py-3 mb-5">
            <p class="mb-0 fst-italic">
              <?= $vimi->visi ?>
            </p>
          </div>

          <h2 class="fw-bold text-primary mb-4">MISI</h2>
          <div class="text-start">
            <ol class="text-dark" style="font-size: 1.1rem;">
              <?php foreach ($misiList as $misi): ?>
                <?php if (trim($misi) !== ''): ?>
                  <li><?= htmlspecialchars($misi) ?></li>
                <?php endif; ?>
              <?php endforeach; ?>
            </ol>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php
  $qkepsek = "SELECT * FROM headmasters";
  $resKepsek = mysqli_query($connect, $qkepsek) or die(mysqli_error($connect));
  ?>

  <!-- PROFIL KEPALA SEKOLAH -->
  <div class="container-fluid py-5 team-section" id="kepsek" style="background: #e6f0ff;">
    <div class="container">
      <div class="text-center mx-auto mb-5" style="max-width: 700px;">
        <h1 class="fw-bold text-primary">PROFIL KEPALA SEKOLAH</h1>
        <p class="text-secondary fst-italic">
          "Dengan kepemimpinan yang bijak, kepala sekolah membawa sekolah menuju masa depan yang lebih baik."
        </p>
        <hr class="mx-auto mt-3 mb-4" style="width: 120px; height: 3px; background-color: #0d6efd; border: none;">
      </div>

      <div class="row g-4 justify-content-center">
        <?php while ($kepsek = $resKepsek->fetch_object()): ?>
          <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden team-card h-100 position-relative">
              <div class="position-relative overflow-hidden">
                <img class="card-img-top"
                  src="../../storages/kepsek/<?= $kepsek->headmaster_photo ?>"
                  alt="<?= $kepsek->headmaster_name ?>"
                  style="height: 350px; object-fit: cover;">
                <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center align-items-center text-center p-3">
                  <p class="text-white mb-0 fw-semibold"><?= $kepsek->major ?></p>
                </div>
              </div>
              <div class="card-body text-center p-4 bg-white">
                <h5 class="fw-bold text-primary mb-1"><?= $kepsek->headmaster_name ?></h5>
                <small class="text-muted"><?= $kepsek->major ?></small>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  </div>

  <!-- CSS TAMBAHAN -->
  <style>
    .team-card {
      transition: all 0.4s ease;
    }

    .team-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .overlay {
      background: rgba(13, 110, 253, 0.6);
      opacity: 0;
      transition: all 0.4s ease;
    }

    .team-card:hover .overlay {
      opacity: 1;
    }

    .team-section {
      background: linear-gradient(180deg, #e6f0ff 0%, #f8fbff 100%);
    }
  </style>


  <?php
  $qTeachers = "SELECT * FROM teachers";
  $resTeachers = mysqli_query($connect, $qTeachers) or die(mysqli_error($connect));
  ?>
  <div class="container-fluid team-section" id="guru">
    <div class="container text-white">
      <div class="text-center mx-auto mb-5" style="max-width: 700px;">
        <h1 class="fw-bold">PROFIL GURU</h1>
        <p class="text-dark">Kami memiliki tenaga pengajar yang ahli di bidangnya masing-masing, siap membimbing dengan sepenuh hati.</p>
      </div>
      <div class="row g-4 justify-content-center">
        <?php while ($teacher = $resTeachers->fetch_object()): ?>
          <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
            <div class="team-item rounded overflow-hidden shadow-sm h-100 text-center position-relative">
              <div class="team-img position-relative overflow-hidden">
                <img class="img-fluid w-100" src="../../storages/guru/<?= $teacher->teachers_photo ?>" alt="<?= $teacher->teachers_name ?>" style="height: 400px; object-fit: cover;">
                <div class="team-overlay position-absolute top-0 start-0 w-100 h-100">
                  <div class="text-white">
                    <p class="mb-0"><?= $teacher->teachers_major ?></p>
                  </div>
                </div>
              </div>
              <div class="p-4">
                <h5 class="fw-bold mb-1 text-primary"><?= $teacher->teachers_name ?></h5>
                <small class="text-secondary"><?= $teacher->teachers_major ?></small>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  </div>

  <?php
  include '../partials/footer.php';
  include '../partials/script.php';
  ?>

</body>