<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Resume</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Tambah Resume</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-plus me-1"></i>
                Form Tambah Resume
            </div>
            <div class="card-body">
                <form action="../../actions/skills/store.php" method="POST" enctype="multipart/form-data">                    
                    <div class="mb-3">
                        <label for="skillsinput" class="form-label">Skill</label>
                        <input type="text" class="form-control" id="skilsinput" name="skill" placeholder="Masukkan Skill" required>
                    </div>
                    <div class="mb-3">
                        <label for="percentinput" class="form-label">Percent</label>
                        <input type="percent" class="form-control" id="percentinput" name="percent" placeholder="Masukkan Percent" required>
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