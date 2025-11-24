<?php
$qMajors = "  SELECT * FROM majors";
$resMajors = mysqli_query($connect, $qMajors) or die(mysqli_error($connect));
?>

<!-- Team Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto" style="max-width: 5000px">
            <h1 class="display-9 mb-3">Program Keahlian</h1>
            <p class="text-secondary fs-5 ">
                Kenali beragam jurusan unggulan yang dirancang untuk membekali siswa dengan keahlian praktis dan pengetahuan sesuai kebutuhan dunia kerja dan industri masa kini.
            </p>
        </div><br><br>
        <div class="row g-4">
            <?php while ($item = $resMajors->fetch_object()): ?>
                <div class="col-lg-4 col-md-8 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item rounded">
                        <img class="w-100 rounded img-fluid object-fit-over" src="../../storages/majors/<?= $item->majors_image ?>" alt="" style="height: 250px;" />
                        <div class="text-center p-4">
                            <h5><?= $item->majors_name ?></h5>
                            <span><?= $item->head ?></span>
                        </div>
                        <div class="team-text text-center bg-white p-4">
                            <h5><?= $item->majors_name ?></h5>
                            <p><?= $item->head ?></p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>
<!-- Team End -->