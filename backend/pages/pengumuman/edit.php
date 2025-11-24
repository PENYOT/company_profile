<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>

<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <h1 class="mt-4">Pengumuman</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Ubah Data Pengumuman</li>
                </ol>
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white d-flex align-items-center">
                        <i class="fas fa-school me-2"></i>
                        <strong>Edit Pengumuman</strong>
                    </div>
                    <div class="card-body">
                        <?php
                        include '../../actions/pengumuman/show.php';
                        ?>
                        <form action="../../actions/pengumuman/update.php?id=<?= $announcement->id ?>" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="tittleinput" class="form-label">Judul</label>
                                <input type="text" class="form-control" id="tittleinput" name="announcements_tittle" placeholder="Masukkan Gambar" value="<?= $announcement->announcements_tittle?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="announcementsdescriptioninput" class="form-label">Deskripsi</label>
                                <input type="text" class="form-control" id="announcementsdescriptioninput" name="announcements__description" placeholder="Masukkan Pekerjaan" value="<?= $announcement->announcements_description ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="dateinput" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" id="dateinput" name="date" placeholder="Masukkan Tempat" value="<?= $announcement->date ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label d-block">Gambar Penngumuman</label>
                                <img src="../../../storages/pengumuman/<?= $announcement->announcements_image ?>"
                                    class="img-thumbnail mb-2" width="180" height="180" alt="logo">
                                <input type="file" class="form-control" name="Gambar">
                            </div>
                            <div class="d-flex justify-content-end">
                                <a href="index.php" class="btn btn-secondary me-2">Batal</a>
                                <button type="submit" name="tombol" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<style>
    main {
        margin-top: 120px;
        /* agar tidak ketutup navbar */
        margin-left: 250px;
        /* agar tidak ketutup sidebar (jika sidebar lebarnya 250px) */
        padding: 20px;
    }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>