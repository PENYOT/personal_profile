<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">resumes</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Detail resumes</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-plus me-1"></i>
                Form Detail resumes
            </div>
            <div class="card-body">
                <?php
                    include '../../actions/resumes/show.php';
                ?>
                <form>                    
                    <div class="mb-3">
                        <label for="dateinput" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" value="<?= $resumes->date?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="jobinput" class="form-label">Pekerjaan</label>
                        <input type="text" class="form-control" value="<?= $resumes->job?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="placeinput" class="form-label">Tempat</label>
                        <input type="text" class="form-control" value="<?= $resumes->place?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="deskriptioninput" class="form-label">Deskripsi</label>
                        <input type="text" class="form-control" value="<?= $resumes->description?>" disabled>
                    </div>
                    <div class="d-flex justify-content-end">
                        <a href="index.php" class="btn btn-secondary me-2">Kembali</a>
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