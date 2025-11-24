<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';

// Total pesan
$qabouts = "SELECT * FROM vimi ORDER BY id DESC";
$result = mysqli_query($connect, $qabouts) or die(mysqli_error($connect));
$no = 1;
$count = mysqli_num_rows($result);
?>

<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <!-- Judul Halaman -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold mb-0">Visi Misi</h3>
                        <small class="text-muted">Informasi Tentang Visi Misi</small>
                    </div>
                    <a href="./create.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Tambah visi misi
                    </a>
                </div>

                <!-- Card Tabel Pesan -->
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 text-white"><i class="bi bi-book me-2"></i> Daftar visi misi</h6>
                        <span class="badge bg-light text-primary"><?= $count ?> Data</span>
                    </div>

                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered align-middle mb-0">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Visi</th>
                                        <th>Misi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    while ($item = $result->fetch_object()):
                                    ?>
                                        <tr>
                                            <td><?= $no ?></td>
                                            <td><?= substr($item->visi, 0, 70) ?></td>
                                            <td><?= substr($item->misi, 0, 80) ?></td>
                                            <td>
                                                <a href="./detail.php?id=<?= $item->id ?>" class="btn btn-sm btn-outline-success me-1" title="Lihat">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-sm btn-outline-warning me-1" title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <a href="../../actions/vimi/destroy.php?id=<?= $item->id ?>"
                                                    class="btn btn-sm btn-outline-danger" title="Hapus"
                                                    onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php
                                        $no++;
                                    endwhile;
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
    main {
        margin-top: 120px;
        margin-left: 250px;
        padding: 20px;
    }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>