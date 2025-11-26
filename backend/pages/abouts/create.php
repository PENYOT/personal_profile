<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">About</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Tambah About</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-plus me-1"></i>
                Form Tambah About
            </div>
            <div class="card-body">
                <form action="../../actions/abouts/store.php" method="POST" enctype="multipart/form-data">                    
                    <div class="mb-3">
                        <label for="nameinput" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nameinput" name="name" placeholder="Masukkan nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="borninput" class="form-label">Tanggal Lahir</label>
                        <input type="date" class="form-control" id="borninput" name="born" required>
                    </div>
                    <div class="mb-3">
                        <label for="zipCodeinput" class="form-label">Kode Pos</label>
                        <input type="number" class="form-control" id="zipCodeinput" name="zip_code" placeholder="Masukkan Kode pos" required>
                    </div>
                    <div class="mb-3">
                        <label for="emailinput" class="form-label">Email</label>
                        <input type="email" class="form-control" id="emailinput" name="email" placeholder="Masukkan email" required>
                    </div>
                    <div class="mb-3">
                        <label for="phoneinput" class="form-label">Telephone</label>
                        <input type="number" class="form-control" id="phoneinput" name="phone" placeholder="Masukkan No Telephone" required>
                    </div>
                    <div class="mb-3">
                        <label for="TotalProjectinput" class="form-label">Total Project</label>
                        <input type="number" class="form-control" id="totalProjectinput" name="total_project" placeholder="Masukkan Total Project" required>
                    </div>
                    <div class="mb-3">
                        <label for="workinput" class="form-label">Pekerjaan</label>
                        <input type="text" class="form-control" id="workinput" name="work" placeholder="Masukkan Pekerjaan" required>
                    </div>
                    <div class="mb-3">
                        <label for="adderssinput" class="form-label">Alamat</label>
                        <textarea name="address" id="addressinput" class="form-control" placeholder="Masukkan alamat" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="gambarinput" class="form-label">Gambar</label>
                        <input type="file" class="form-control" id="gambarinput" name="image" required>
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