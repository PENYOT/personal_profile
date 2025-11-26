<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Services</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Detail Services</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-plus me-1"></i>
                Form Detail Services
            </div>
            <div class="card-body">
                <?php
                    include '../../actions/socmeds/show.php';
                ?>
                <form>                    
                   <div class="mb-3">
                        <label for="iconinput" class="form-label">Icon</label><br>
                        <img src="../../../storages/socmeds/<?= $socmeds->icon?>" width="100" height="100" alt="image">
                    </div>
                    <div class="mb-3">
                        <label for="linkinput" class="form-label">Link</label>
                        <input type="url" class="form-control" value="<?= $socmeds->link?>" disabled>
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