<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <h1 class="mt-4">Visi Misi</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Ubah Data Visi Misi</li>
                </ol>
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white d-flex align-items-center">
                        <i class="fas fa-school me-2"></i>
                        <strong>Visi Misi Sekolah</strong>
                    </div>
                    <div class="card-body">
                        <?php
                        include '../../actions/vimi/show.php';
                        ?>
                        <form action="../../actions/vimi/update.php?id=<?= $vimi->id ?>" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="tittleinput" class="form-label">visi</label>
                                <input type="text" class="form-control" id="tittleinput" name="visi" placeholder="Masukkan nama" value="<?= $vimi->visi ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="desciptioninput" class="form-label">misi</label>
                                <textarea type="text" class="form-control" id="descriptioninput" name="misi" placeholder="Masukkan deskripsi" value="<?= $vimi->misi ?>" required></textarea>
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