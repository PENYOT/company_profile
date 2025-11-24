<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="row justify-content-center">
        <div class="col-lg-11 col-xl-10">
            <div class="bg-light shadow-lg border-0 p-4 rounded-3 mb-4">
                <h1 class="mt-4">Visi Misi</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Tambah Visi Misi sekolah</li>
                </ol>
                <div class="card mb-4">
                    <div class="card-header bg-primary ">
                        <h5 class="mb-0 text-white"><i class="bi bi-building me-2"></i> Tambah Data Visi Misi</h5>
                    </div>
                    <div class="card-body">
                        <form action="../../actions/vimi/store.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="visiInput" class="form-label">Visi</label>
                                <textarea type="text" class="form-control" id="visiInput" name="visi" placeholder="Masukkan nama Visi"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="misiInput" class="form-label">Misi</label>
                                <textarea type="text" class="form-control" id="misiInput" name="misi"  placeholder="asukkan Misi"></textarea>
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
        margin-top: 100px;
        /* agar tidak ketutup navbar */
        margin-left: 130px;
        /* agar tidak ketutup sidebar (jika sidebar lebarnya 250px) */
        padding: 50px;
    }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>