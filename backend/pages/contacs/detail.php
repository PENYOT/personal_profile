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
            <li class="breadcrumb-item active">Detail Contacs</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-plus me-1"></i>
                Form Detail Contacs
            </div>
            <div class="card-body">
                <?php
                    include '../../actions/contacs/show.php';
                ?>
                <form>                    
                    <div class="mb-3">
                        <label for="nameinput" class="form-label">Nama</label>
                        <input type="text" class="form-control"  value="<?= $contacs->nama?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="emailinput" class="form-label">Email</label>
                        <input type="email" class="form-control"  value="<?= $contacs->email?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="subjectinput" class="form-label">Subjek</label>
                        <input type="text" class="form-control"  value="<?= $contacs->subject?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="messsageinput" class="form-label">Pesan</label>
                        <input type="text" class="form-control" value="<?= $contacs->message?>" disabled>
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