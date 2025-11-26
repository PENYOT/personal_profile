<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Blogs</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Detail Blogs</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-plus me-1"></i>
                Form Detail Blogs
            </div>
            <div class="card-body">
                <?php
                    include '../../actions/blogs/show.php';
                ?>
                <form>                    
                    <div class="mb-3">
                        <label for="imageinput" class="form-label">Gambar</label>
                        <img src="../../../storages/blogs/<?= $blogs->image?>" width="100" height="100" alt="image">
                    </div>
                    <div class="mb-3">
                        <label for="dateinput" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" value="<?= $blogs->date?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="authorinput" class="form-label">Pengarang</label>
                        <input type="text" class="form-control" value="<?= $blogs->author?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="titleinput" class="form-label">Judul</label>
                        <input type="text" class="form-control" value="<?= $blogs->tittle?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="descriptioninput" class="form-label">Deskripsi</label>
                        <textarea type ="text" class="form-control"  disabled><?= $blogs->description?></textarea>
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