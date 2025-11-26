<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Contacs</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Ubah Data Contacs</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-plus me-1"></i>
                Form Ubah Contacs
            </div>
            <div class="card-body">
                <?php
                    include '../../actions/projects/show.php';
                ?>
                <form action="../../actions/projects/update.php?id=<?= $projects->id?>" method="POST" enctype="multipart/form-data">                    
                   <div class="mb-3">
                        <img src="../../../storages/projects/<?= $projects->image?>" width="180" height="180" alt="image">
                        <label for="imageinput" class="form-label">Gambar</label>
                        <input type="file" class="form-control" id="imageinput" name="image">
                    </div> 
                    <div class="mb-3">
                        <label for="titleinput" class="form-label">Judul</label>
                        <input type="text" class="form-control" id="titleinput" name="title" placeholder="Masukkan judul"value="<?= $projects->title?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="jobinput" class="form-label">Pekerjaan</label>
                        <input type="text" class="form-control" id="jobinput" name="job" placeholder="Masukkan Pekerjaan" value="<?= $projects->job?>" required>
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