<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Contact</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Contact</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-table me-1"></i>
                Data Contact
                <a href="./create.php" class="btn btn-sm btn-primary ms-auto">Tambah</a>
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Pesan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                            $contacs = "SELECT * FROM contacs";
                            $result = mysqli_query($connect, $contacs) or die(mysqli_error($connect));

                            $no = 1;
                            while ($item = $result->fetch_object()):
                        ?>
                            <tr>
                                <td><?= $no ?></td>
                                <td><?= $item->nama ?></td>
                                <td><?= $item->email ?></td>
                                <td><?= $item->message ?></td>
                            
                            <td>
                                <a href="./detail.php?id=<?= $item->id ?>" class="btn btn-sm btn-success">Detail</a>
                                <a href="../../actions/contacs/destroy.php?id=<?= $item->id ?>" class="btn btn-sm btn-danger" onclick="return confirm('apakah anda yakin')"> Hapus</a>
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