<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';

$qContact = "SELECT * FROM contacts ORDER BY id DESC";
$result = mysqli_query($connect, $qContact) or die(mysqli_error($connect));
$count = mysqli_num_rows($result);
?>

<!-- Wrapper utama -->
<div class="d-flex flex-column min-vh-100" style="margin-left:250px; margin-top:0px; overflow-x:hidden;">
    <main class="flex-grow-1 py-4">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-12 col-xl-12">
                    <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                        <!-- Judul Halaman -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h3 class="fw-bold mb-0">Kontak Sekolah</h3>
                                <small class="text-muted">Informasi Tentang Kontak Sekolah</small>
                            </div>
                            <a href="./create.php" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Kontak
                            </a>
                        </div>

                        <!-- Card -->
                        <div class="card shadow-sm border-0 rounded-3">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 text-white"><i class="bi bi-telephone me-2"></i> Daftar Kontak</h6>
                                <span class="badge bg-light text-primary"><?= $count ?> Data</span>
                            </div>

                            <div class="card-body p-4">
                                <div class="table-responsive">
                                    <table id="tableContacts" class="table table-striped table-hover table-bordered align-middle mb-0">
                                        <thead class="table-light text-center">
                                            <tr>
                                                <th style="width: 50px;">No</th>
                                                <th style="width: 80px;">Gambar</th>
                                                <th style="width: 180px;">Kontak</th>
                                                <th style="width: 200px;">Email</th>
                                                <th style="width: 200px;">Tautan</th>
                                                <th style="width: 150px;">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            while ($item = mysqli_fetch_object($result)):
                                            ?>
                                                <tr>
                                                    <td class="text-center"><?= $no ?></td>
                                                    <td>
                                                        <?php if (!empty($item->icon)) : ?>
                                                            <i class="<?= htmlspecialchars($item->icon) ?>"></i>
                                                        <?php else : ?>
                                                            <span>Tidak ada ikon</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= htmlspecialchars($item->contact) ?></td>
                                                    <td><?= htmlspecialchars($item->email) ?></td>
                                                    <td>
                                                        <a href="<?= htmlspecialchars($item->link_url) ?>" target="_blank">
                                                            <?= htmlspecialchars($item->link_url) ?>
                                                        </a>
                                                    </td>
                                                    <td class="text-center">
                                                        <a href="./detail.php?id=<?= $item->id ?>" class="btn btn-sm btn-outline-success me-1" title="Lihat">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-sm btn-outline-warning me-1" title="Edit">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                        <a href="../../actions/contacts/destroy.php?id=<?= $item->id ?>"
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
            $('#tableContacts').DataTable({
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