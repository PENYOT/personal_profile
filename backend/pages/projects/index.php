<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">projects</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">projects</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-table me-1"></i>
                Data projects
                <a href="./create.php" class="btn btn-sm btn-primary ms-auto">Tambah</a>
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Pekerjaan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                            $projects = "SELECT * FROM projects";
                            $result = mysqli_query($connect, $projects) or die(mysqli_error($connect));

                            $no = 1;
                            while ($item = $result->fetch_object()):
                    ?>
                            <tr>
                                <td><?= $no ?></td>
                                <td>
                                    <img src="../../../storages/projects/<?= $item->image ?>" alt="image" width="100" height="100">
                                </td>
                                <td><?= $item->title ?></td>
                                <td><?= $item->job ?></td>
                            
                            <td>
                                <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-sm btn-warning">Ubah</a>
                                <a href="../../actions/projects/destroy.php?id=<?= $item->id ?>" class="btn btn-sm btn-danger" onclick="return confirm('apakah anda yakin')"> Hapus</a>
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