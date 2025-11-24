<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-11">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <h1 class="mt-4">Guru Sekolah</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Ubah Data Guru </li>
                </ol>
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white d-flex align-items-center">
                        <i class="fas fa-school me-2"></i>
                        <strong>Edit Guru </strong>
                    </div>
                    <div class="card-body">
                        <?php
                        include '../../actions/guru/show.php';
                        ?>
                        <form action="../../actions/guru/update.php?id=<?= $guru->id ?>" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">

                                <label for="iconinput" class="form-label">Foto</label><br>
                                <img src="../../../storages/guru/<?= $guru->teachers_photo ?>" width="180" height="180" alt="image">
                                <input type="file" class="form-control" id="iconinput" name="teachers_photo" placeholder="Masukkan Foto" value="<?= $guru->teachers_photo ?>">
                            </div>
                            <div class="mb-3">
                                <label for="nameinput" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="nameinput" name="teachers_name" placeholder="Masukkan Nama Guru" value="<?= $guru->teachers_name ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="mapelinput" class="form-label">mapel</label>
                                <input type="text" class="form-control" id="mapelinput" name="teachers_major" placeholder="Masukkan Nama Guru" value="<?= $guru->teachers_major ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="jkinput" class="form-label">Jenis Kelamin</label>
                                <select class="form-select" id="jkinput" name="jk" value="<?= $guru->jk?>" required>
                                    <option>Laki - Laki</option>
                                    <option>Perempuan</option>
                                </select>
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