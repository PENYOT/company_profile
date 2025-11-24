<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>
<?php
$qschool = "SELECT * FROM galleries ORDER BY id DESC";
$result = mysqli_query($connect, $qschool);
$count = mysqli_num_rows($result); ?>

<div class="d-flex flex-column min-vh-100" style="margin-left:250px; margin-top:0px; overflow-x:hidden;">
    <main class="flex-grow-1 py-4">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-12 col-xl-12">
                    <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                        <!-- Judul Halaman -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h3 class="fw-bold mb-0">Galleri Sekolah</h3>
                                <small class="text-muted">Informasi Tentang Galleri Sekolah</small>
                            </div>
                            <a href="./create.php" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Galleri
                            </a>
                        </div>

                        <!-- Card -->
                        <div class="card shadow-sm border-0 rounded-3">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 text-white"><i class="bi bi-building me-2"></i> Daftar Galeri</h6>
                                <span class="badge bg-light text-primary"><?= $count ?> Data</span>
                            </div>

                            <div class="card-body p-4">
                                <div class="table-responsive">
                                    <table id="tableGaleri" class="table table-hover table-bordered align-middle mb-0">
                                        <thead class="table-light text-center">
                                            <tr>
                                                <th>No</th>
                                                <th>Gambar</th>
                                                <th>Penggarang</th>
                                                <th>Tanggal</th>
                                                <th>Deskripsi</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            // iterasi hasil query
                                            while ($item = mysqli_fetch_object($result)):
                                                $Gambar = !empty($item->image) ? "../../../storages/galeri/{$item->image}" : "https://via.placeholder.com/50";
                                            ?>
                                                <tr>
                                                    <td><?= $no ?></td>
                                                    <td class="text-center">
                                                        <img src="<?= $Gambar ?>"
                                                            alt="logo" width="50" height="50" class="rounded-circle border">
                                                    </td>
                                                    <td><?= $item->author ?></td>
                                                    <td><?= $item->date ?></td>
                                                    <td><?= $item->description ?></td>

                                                    <td>
                                                        <a href="./detail.php?id=<?= $item->id ?>" class="btn btn-sm btn-outline-success me-1" title="Lihat">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-sm btn-outline-warning me-1" method="post" title="Edit">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                        <a href="../../actions/contacs/destroy.php?id=<?= $item->id ?>"
                                                            class="btn btn-sm btn-outline-danger" title="Hapus"
                                                            onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">
                                                            <i class="bi bi-trash"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php
                                                $no++;
                                            endwhile;
                                            // jangan lupa free result (opsional)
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
            $('#tableGaleri').DataTable({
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