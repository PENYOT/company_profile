<?php
// includes tampilan
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

// pastikan koneksi ada
if (!isset($connect)) {
    include '../../app.php'; // atau include '../../config/koneksi.php';
}

// jalankan query
$qschool = "SELECT * FROM abouts ORDER BY id DESC";
$result = mysqli_query($connect, $qschool);

// jika query error
if (!$result) {
    $err = mysqli_error($connect);
    echo "
    <div class='container-fluid py-4'>
      <div class='alert alert-danger'>Terjadi kesalahan query: $err</div>
    </div>
    ";
    exit;
}

$count = mysqli_num_rows($result);
?>
<div class="d-flex flex-column min-vh-100" style="margin-left:250px; margin-top:0px; overflow-x:hidden;">
    <main class="flex-grow-1 py-4">
        <div class="container">
            <!-- Main Content -->
            <div class="row g-4 justify-content-center">
                <div class="col-lg-12 col-xl-11">
                    <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                        <!-- Judul Halaman -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h3 class="fw-bold mb-0">Data Tentang Sekolah</h3>
                                <small class="text-muted">Informasi Tentang Sekolah</small>
                            </div>
                            <a href="./create.php" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Data
                            </a>
                        </div>

                        <!-- Card -->
                        <div class="card shadow-sm border-0 rounded-3">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 text-white"><i class="bi bi-building me-2"></i> Daftar Sekolah</h6>
                                <span class="badge bg-light text-primary"><?= $count ?> Data</span>
                            </div>

                            <div class="card-body p-4">
                                <div class="table-responsive overflow-x:hidden">
                                    <table id="tableAbouts" class="table table-striped table-bordered align-middle mb-0">
                                        <thead class="table-light text-center">
                                            <tr>
                                                <th style="width: 50px;">No</th>
                                                <th style="width: 80px;">Logo</th>
                                                <th>Nama </th>
                                                <th>Tagline</th>
                                                <th style="width: 120px;">Sejak</th>
                                                <th>Alamat</th>
                                                <th style="width: 150px;">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            while ($item = mysqli_fetch_object($result)):
                                                $logo = !empty($item->school_logo) ? "../../../storages/abouts/{$item->school_logo}" : "https://via.placeholder.com/50";
                                            ?>
                                                <tr>
                                                    <td class="text-center"><?= $no ?></td>
                                                    <td class="text-center">
                                                        <img src="<?= $logo ?>" alt="logo" width="50" height="50" class="rounded-circle border">
                                                    </td>
                                                    <td class="fw-semibold"><?= htmlspecialchars($item->school_name ?? $item->name ?? '-') ?></td>
                                                    <td class="fw-semibold"><?= htmlspecialchars($item->school_tagline ?? '-') ?></td>
                                                    <td class="text-center"><?= htmlspecialchars($item->since ?? '-') ?></td>
                                                    <td class="text-muted"><?= htmlspecialchars(substr($item->alamat, 0, 50)) ?>...</td>
                                                    <td class="text-center">
                                                        <a href="./detail.php?id=<?= $item->id ?>" class="btn btn-sm btn-outline-success me-1" title="Lihat">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-sm btn-outline-warning me-1" title="Edit">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                        <a href="../../actions/abouts/destroy.php?id=<?= $item->id ?>"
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
                            </div><!-- end card-body -->
                        </div><!-- end card -->
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php
    include '../../partials/footer.php';
    include '../../partials/script.php';
    ?>
    <style>
        .dataTables_wrapper .dataTables_scrollBody {
            overflow: hidden !important;
        }
    </style>
</div>


<script>
    $(document).ready(function() {
        $('#tableAbouts').DataTable({
            pageLength: 10,
            lengthChange: true,
            ordering: true,
            autoWidth: false,
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
            }
        });

    });
</script>