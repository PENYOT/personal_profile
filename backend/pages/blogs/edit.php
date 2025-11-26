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
            <li class="breadcrumb-item active">Ubah Data Blogs</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-plus me-1"></i>
                Form Ubah Blogs
            </div>
            <div class="card-body">
                <?php
                    include '../../actions/blogs/show.php';
                ?>
                <form action="../../actions/blogs/update.php?id=<?= $blogs->id?>" method="POST" enctype="multipart/form-data"> 
                    <div class="mb-3">
                        <img src="../../../storages/blogs/<?= $blogs->image?>" width="180" height="180" alt="image">
                        <label for="gambarinput" class="form-label">Gambar</label>
                        <input type="file" class="form-control" id="gambarinput" name="image">
                    </div>                   
                    <div class="mb-3">
                        <label for="dateinput" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="dateinput" name="date" placeholder="Masukkan nama" value="<?= $blogs->date?>" required >
                    </div>
                    <div class="mb-3">
                        <label for="authorinput" class="form-label">Pengarang</label>
                        <input type="text" class="form-control" id="authorinput" name="author" placeholder="Masukkan Tanggal Lahir" value="<?= $blogs->author?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="tittleinput" class="form-label">Judul</label>
                        <input type="text" class="form-control" id="tittleinput" name="tittle" placeholder="Masukkan nama" value="<?= $blogs->tittle?>" required >
                    </div>
                    <div class="mb-3">
                        <label for="desciptioninput" class="form-label">Description</label>
                        <input type="text" class="form-control" id="descriptioninput" name="description" placeholder="Masukkan deskripsi" value="<?= $blogs->description?>" required>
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