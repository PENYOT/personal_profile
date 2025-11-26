<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';?>


<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Resumes</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">resume</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-table me-1"></i>
                Data resume
                <a href="./create.php" class="btn btn-sm btn-primary ms-auto">Tambah</a>
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tempat</th>
                            <th>Pekerjaan</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                            $resumes = "SELECT * FROM resumes";
                            $result = mysqli_query($connect, $resumes) or die(mysqli_error($connect));

                            $no = 1;
                            while ($item = $result->fetch_object()):
                    ?>
                            <tr>
                                <td><?= $no ?></td>
                                <td><?= $item->place ?></td>
                                <td><?= $item->job ?></td>
                                <td><?= $item->description ?></td>
                            
                            <td>
                                <a href="./detail.php?id=<?= $item->id ?>" class="btn btn-sm btn-success">Detail</a>
                                <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-sm btn-warning">Ubah</a>
                                <a href="../../actions/resumes/destroy.php?id=<?= $item->id ?>" class="btn btn-sm btn-danger" onclick="return confirm('apakah anda yakin')"> Hapus</a>
                            </td>
                            </tr>
                        <?php
                            $no++;
                            endwhile
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>