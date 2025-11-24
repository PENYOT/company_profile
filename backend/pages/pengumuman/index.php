<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';

$qPengumuman = "SELECT * FROM announcements ORDER BY id DESC";
$result = mysqli_query($connect, $qPengumuman) or die(mysqli_error($connect));
$count = mysqli_num_rows($result);
?>

<div class="d-flex flex-column min-vh-100" style="margin-left:250px; margin-top:0px; overflow-x:hidden;">
    <main class="flex-grow-1 py-4">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-12 col-xl-11">
                    <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                        <!-- Judul Halaman -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>   
                                <h3 class="fw-bold mb-0">Pengumuman Sekolah</h3>
                                <small class="text-muted">Informasi Tentang Pengumuman Sekolah</small>
                            </div>
                            <a href="./create.php" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Pengumuman
                            </a>
                        </div>

                        <!-- Card -->
                        <div class="card shadow-sm border-0 rounded-3">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 text-white"><i class="bi bi-megaphone me-2"></i> Daftar Pengumuman</h6>
                                <span class="badge bg-light text-primary"><?= $count ?> Data</span>
                            </div>

                            <div class="card-body p-4">
                                <div class="table-responsive">
                                    <table id="tablePengumuman" class="table table-striped table-hover table-bordered align-middle mb-0">
                                        <thead class="table-light text-center">
                                            <tr>
                                                <th style="width: 50px;">No</th>
                                                <th style="width: 80px;">Gambar</th>
                                                <th style="width: 220px;">Judul</th>
                                                <th style="width: 150px;">Tanggal</th>
                                                <th>Deskripsi</th>
                                                <th style="width: 180px;">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-center">
                                            <?php
                                            $no = 1;
                                            while ($item = mysqli_fetch_object($result)):
                                                $Gambar = !empty($item->announcements_image)
                                                    ? "../../../storages/pengumuman/{$item->announcements_image}"
                                                    : "https://via.placeholder.com/50";
                                            ?>
                                                <tr>
                                                    <td><?= $no ?></td>
                                                    <td>
                                                        <img src="<?= $Gambar ?>" alt="gambar" width="50" height="50" class="rounded-circle border">
                                                    </td>
                                                    <td class="text-start"><?= htmlspecialchars($item->announcements_tittle) ?></td>
                                                    <td><?= $item->date ?></td>
                                                    <td class="text-start"><?= htmlspecialchars(substr($item->announcements_description, 0, 50)) ?><?= strlen($item->announcements_description) > 50 ? '...' : '' ?></td>
                                                    <td>
                                                        <a href="./detail.php?id=<?= $item->id ?>" class="btn btn-sm btn-outline-success me-1" title="Lihat">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-sm btn-outline-warning me-1" title="Edit">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                        <a href="../../actions/pengumuman/destroy.php?id=<?= $item->id ?>"
                                                            class="btn btn-sm btn-outline-danger" title="Hapus"
                                                            onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">
                                                            <i class="bi bi-trash"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php
                                                $no++;
                                            endwhile;
                                            mysqli_free_result($result);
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


    <?php
    include '../../partials/footer.php';
    include '../../partials/script.php';
    ?>

    <script>
        $(document).ready(function() {
            $('#tablePengumuman').DataTable({
                pageLength: 10,
                lengthChange: true,
                ordering: true,
                autoWidth: false,
                scrollX: false,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
                }
            });
        });
    </script>