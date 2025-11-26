<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Socmeds</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Socmeds</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-table me-1"></i>
                Data Socmeds
                <a href="./create.php" class="btn btn-sm btn-primary ms-auto">Tambah</a>
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Icon</th>
                            <th>Link</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $socmeds = "SELECT * FROM socmeds";
                            $result = mysqli_query($connect, $socmeds) or die(mysqli_error($connect));

                            $no = 1;
                            while ($item = $result->fetch_object()):
                    ?>
                            <tr>
                                <td><?= $no ?></td>
                                <td>
                                    <img src="../../../storages/socmeds/<?= $item->icon ?>" 
                                    alt="image" width="100" height="100">
                                </td>
                                <td><?= $item->link ?></td>                            
                            <td>
                                <a href="./detail.php?id=<?= $item->id ?>" class="btn btn-sm btn-success">Detail</a>
                                <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-sm btn-warning">Ubah</a>
                                <a href="../../actions/socmeds/destroy.php?id=<?= $item->id ?>" class="btn btn-sm btn-danger" onclick="return confirm('apakah anda yakin')"> Hapus</a>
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