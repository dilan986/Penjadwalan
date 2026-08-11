<?php
session_start();

// cek apakah yang mengakses halaman ini sudah login
if ($_SESSION['status'] != "login") {
    header("location:../login.php?pesan=bukanadmin");
}
include '../assets/koneksi.php';
include('includes/header.php');
include('includes/topbar.php');
include('includes/sidebar.php');

?>

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Admin</h1>
                </div>
                <!-- /.col -->
                <div class="col-sm-6"></div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"></h3>
                            <div class="card-tools">
                                <a href="#" type="button" class="btn btn-primary btn-sm btn-flat" data-bs-toggle="modal" data-bs-target="#myModaltambah">
                                    <i class="fa fa-plus"></i>
                                    Tambah Data
                                </a>

                            </div>
                        </div>

                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>Username</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $data = mysqli_query($koneksi, "select * from data_admin");
                                    while ($d = mysqli_fetch_array($data)) {
                                    ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo $d['username']; ?></td>
                                            <td>
                                                <a href="editadmin.php?id_admin=<?php echo ($d['id_admin']); ?>" class="btn btn-warning btn-sm btn-flat">
                                                    <i class="fa fa-edit"> EDIT </i>
                                                </a>
                                                <a href="delete/deleteadmin.php?dg=<?php echo ($d['id_admin']); ?>" class="btn btn-danger btn-sm btn-flat" onclick="return confirm('Yakin ingin menghapus data sekarang?');">
                                                    <i class="fa fa-trash"> HAPUS </i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php } ?>

                                </tbody>

                            </table>
                            <!-- The Modal Tambah -->
                            <div class="modal" id="myModaltambah">
                                <div class="modal-dialog">
                                    <div class="modal-content">

                                        <!-- Modal Header -->
                                        <div class="modal-header">
                                            <h4 class="modal-title">Tambah Data Admin</h4>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <!-- Modal body -->
                                        <div class="modal-body">
                                            <form method="post" action="insert/tambahadmin.php">
                                                <!-- Input Text Field-->
                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Username</span>
                                                    </div>
                                                    <input type="text" class="form-control" required name="username">
                                                </div>

                                                <!-- Input Text Field-->
                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Password</span>
                                                    </div>
                                                    <input type="password" class="form-control" required name="password">
                                                </div>


                                        </div>

                                        <!-- Modal footer -->
                                        <div class="modal-footer">
                                            <!-- Input Button-->
                                            <input class="btn btn-success" type="submit" value="Simpan">

                                            </form>
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
                                        </div>

                                    </div>
                                </div>
                            </div>


                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
            </div>

        </div>
        <!-- /.container-fluid -->
    </section>

</div>

<?php
include('includes/footer.php');
?>