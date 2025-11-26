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
                    include '../../actions/resumes/show.php';
                ?>
                <form action="../../actions/resumes/update.php?id=<?= $resumes->id?>" method="POST" enctype="multipart/form-data">                    
                   <div class="mb-3">
                        <label for="dateinput" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="dateinput" name="date" placeholder="Masukkan Gambar" value="<?= $resumes->date?>"required>
                    </div>
                    <div class="mb-3">
                        <label for="jobinput" class="form-label">Pekerjaan</label>
                        <input type="text" class="form-control" id="jobinput" name="job" placeholder="Masukkan Pekerjaan" value="<?= $resumes->job?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="placeinput" class="form-label">Tempat</label>
                        <input type="text" class="form-control" id="placeinput" name="place" placeholder="Masukkan Tempat" value="<?= $resumes->place?>" required>
                    </div>
                    <div class="mb-3"> 
                        <label for="deskriptioninput" class="form-label">Deskripsi</label>
                        <input type="text" class="form-control" id="deskriptioninput" name="description" placeholder="Masukkan deskripsi" value="<?= $resumes->description?>" required>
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