<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Socmeds</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Ubah Data Socmeds</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-plus me-1"></i>
                Form Ubah Socmeds
            </div>
            <div class="card-body">
                <?php
                    include '../../actions/socmeds/show.php';
                ?>
                <form action="../../actions/socmeds/update.php?id=<?= $socmeds->id?>" method="POST" enctype="multipart/form-data">                    
                    <div class="mb-3">
                        
                        <label for="iconinput" class="form-label">Icon</label><br>
                        <img src="../../../storages/socmeds/<?= $socmeds->icon?>" width="180" height="180" alt="image">
                        <input type="file" class="form-control" id="iconinput" name="icon" placeholder="Masukkan Icon" value="<?= $socmeds->icon?>" >
                    </div>
                    <div class="mb-3">
                        <label for="linkinput" class="form-label">Link</label>
                        <input type="url" class="form-control" id="linkinput" name="link" placeholder="Masukkan Link Socmeds Anda" value="<?= $socmeds->link?>" required>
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