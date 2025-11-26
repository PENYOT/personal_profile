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
            <li class="breadcrumb-item active">Ubah Data About</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-plus me-1"></i>
                Form Ubah About
            </div>
            <div class="card-body">
                <?php
                    include '../../actions/abouts/show.php';
                ?>
                <form action="../../actions/abouts/update.php?id=<?= $about->id?>" method="POST" enctype="multipart/form-data">                    
                    <div class="mb-3">
                        <label for="nameinput" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nameinput" name="name" placeholder="Masukkan nama" value="<?= $about->name?>" required ">
                    </div>
                    <div class="mb-3">
                        <label for="borninput" class="form-label">Tanggal Lahir</label>
                        <input type="date" class="form-control" id="borninput" name="born" placeholder="Masukkan Tanggal Lahir" value="<?= $about->born?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="zipCodeinput" class="form-label">Kode Pos</label>
                        <input type="number" class="form-control" id="zipCodeinput" name="zip_code" placeholder="Masukkan Kode pos" value="<?= $about->zip_code?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="emailinput" class="form-label">Email</label>
                        <input type="email" class="form-control" id="emailinput" name="email" placeholder="Masukkan email" value="<?= $about->email?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="phoneinput" class="form-label">Telephone</label>
                        <input type="number" class="form-control" id="phoneinput" name="phone" placeholder="Masukkan No Telephone" value="<?= $about->phone?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="TotalProjectinput" class="form-label">Total Project</label>
                        <input type="number" class="form-control" id="totalProjectinput" name="total_project" placeholder="Masukkan Total Project" value="<?= $about->total_project?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="workinput" class="form-label">Pekerjaan</label>
                        <input type="text" class="form-control" id="workinput" name="work" placeholder="Masukkan Pekerjaan" value="<?= $about->work?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="addressinput" class="form-label">Alamat</label>
                        <textarea name="address" id="addressinput" class="form-control" placeholder="Masukkan alamat" rows="3"><?= $about->address?></textarea>
                    </div>

                    <div class="mb-3">
                        <img src="../../../storages/abouts/<?= $about->image?>" width="180" height="180" alt="image">
                        <label for="gambarinput" class="form-label">Gambar</label>
                        
                        <input type="file" class="form-control" id="gambarinput" name="image">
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