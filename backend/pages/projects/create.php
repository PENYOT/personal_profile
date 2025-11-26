<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Projects</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Tambah Projects</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-plus me-1"></i>
                Form Tambah Projects
            </div>
            <div class="card-body">
                <form action="../../actions/projects/store.php" method="POST" enctype="multipart/form-data">                    
                    <div class="mb-3">
                        <label for="imageinput" class="form-label">Gambar</label>
                        <input type="file" class="form-control" id="imageinput" name="image" placeholder="Masukkan Gambar" required>
                    </div>
                    <div class="mb-3">
                        <label for="titleinput" class="form-label">Judul</label>
                        <input type="text" class="form-control" id="titleinput" name="title" placeholder="Masukkan judul" required>
                    </div>
                    <div class="mb-3">
                        <label for="jobinput" class="form-label">Pekerjaan</label>
                        <input type="text" class="form-control" id="jobinput" name="job" placeholder="Masukkan Pekerjaan" required>
                    </div>
                    <div class="d-flex justify-content-end">
                        <a href="index.php" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" name="tombol" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php
     include '../../partials/footer.php';
     include '../../partials/script.php';
?>