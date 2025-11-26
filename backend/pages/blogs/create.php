<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Blog</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Tambah Blog</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-plus me-1"></i>
                Form Tambah Blog
            </div>
            <div class="card-body">
                <form action="../../actions/blogs/store.php" method="POST" enctype="multipart/form-data">                    
                    <div class="mb-3">
                        <label for="imageinput" class="form-label">Gambar</label>
                        <input type="file" class="form-control" id="imageinput" name="image" placeholder="Masukkan Gambar" required>
                    </div>
                    <div class="mb-3">
                        <label for="dateinput" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="dateinput" name="date" placeholder="Masukkan Tanggal" required>
                    </div>
                    <div class="mb-3">
                        <label for="authorinput" class="form-label">Pengarang</label>
                        <input type="text" class="form-control" id="authorinput" name="author" placeholder="Masukkan nama pengarang" required>
                    </div>
                    <div class="mb-3">
                        <label for="titleinput" class="form-label">Judul</label>
                        <input type="text" class="form-control" id="titleinput" name="tittle" placeholder="Masukkan judul" required>
                    </div>
                    <div class="mb-3">
                        <label for="descriptioninput" class="form-label">Deskripsi</label>
                        <textarea type ="text" class="form-control" name="description" id="descriptioninput" placeholder="asukkan Deskripsi"></textarea>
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