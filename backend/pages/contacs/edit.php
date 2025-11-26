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
                    include '../../actions/contacs/show.php';
                ?>
                <form action="../../actions/contacs/update.php?id=<?= $contacs->id?>" method="POST" enctype="multipart/form-data">                    
                   <div class="mb-3">
                        <label for="nameinput" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nameinput" name="nama" placeholder="Masukkan nama" value="<?= $contacs->nama?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="emailinput" class="form-label">Email</label>
                        <input type="email" class="form-control" id="emailinput" name="email" placeholder="Masukkan email"  value="<?= $contacs->email?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="subjectinput" class="form-label">Subjek</label>
                        <input type="text" class="form-control" id="subjectinput" name="subject" placeholder="Masukkan subjek" value="<?= $contacs->subject?>"required>
                    </div>
                    <div class="mb-3">
                        <label for="messsageinput" class="form-label">Pesan</label>
                        <input type="text" class="form-control" id="messageinput" name="message" placeholder="Masukkan Pesan" value="<?= $contacs->message?>" required>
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