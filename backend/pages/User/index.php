<?php
include '../../partials/header.php';
include '../../partials/navbar.php';
include '../../partials/sidebar.php';
?>


<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">User</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">User</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-table me-1"></i>
                Data User
                <a href="./create.php" class="btn btn-sm btn-primary ms-auto">Tambah</a>
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>username</th>
                            <th>email</th>
                            <th>password</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Ngaret</td>
                            <td>anas@gmail.com</td>
                            <td>123</td>
                            <td>
                                <a href="" class="btn btn-sm btn-success"> Detail</a>
                                <a href="" class="btn btn-sm btn-warning"> Edit</a>
                                <a href="" class="btn btn-sm btn-danger"> Hapus</a>
                            </td>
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