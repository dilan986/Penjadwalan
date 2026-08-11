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
                    <h1 class="m-0 text-dark">ADVOKAT</h1>
                </div>
                <!-- /.col -->
                <div class="col-sm-6">

                </div>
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
                    <div class="card-body">

                        <!-- tabel -->
                        <table id="example1" class="table table-bordered table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">NIA</th>
                                    <th scope="col">Nomor Telepon</th>
                                    <th scope="col">Alamat</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $data = mysqli_query($koneksi, "select * from advokat");
                                while ($d = mysqli_fetch_array($data)) {
                                ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $d['nama_advokat']; ?></td>
                                        <td><?php echo $d['nia']; ?></td>
                                        <td><?php echo $d['nomor_tlp']; ?></td>
                                        <td><?php echo $d['alamat']; ?></td>
                                        <td>
                                            <a href="editadvokat.php?id_advokat=<?php echo ($d['id_advokat']); ?>" class="btn btn-warning btn-sm btn-flat">
                                                <i class="fa fa-edit"> EDIT </i>
                                            </a>
                                            <a href="delete/deleteadvokat.php?dg=<?php echo ($d['id_advokat']); ?>" class="btn btn-danger btn-sm btn-flat" onclick="return confirm('Yakin ingin menghapus data sekarang?');">
                                                <i class="fa fa-trash"> HAPUS </i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <!-- /.tabel -->

                        <!-- The Modal Tambah -->
                        <div class="modal" id="myModaltambah">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                    <!-- Modal Header -->
                                    <div class="modal-header">
                                        <h4 class="modal-title">Tambah Data Advokat</h4>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <!-- Modal body -->
                                    <div class="modal-body">
                                        <form method="post" action="insert/tambahadvokat.php">

                                            <!-- Input Text Field for  -->
                                            <div class="form-group">
                                                <label for="nama_advokat">Nama Advokat</label>
                                                <input type="text" class="form-control" id="nama_advokat" name="nama_advokat" required>
                                            </div>

                                            <!-- Input Text Field for  -->
                                            <div class="form-group">
                                                <label for="nia">Nia:</label>
                                                <input type="number" class="form-control" id="nia" name="nia" required>
                                            </div>

                                            <!-- Input Text Field for  -->
                                            <div class="form-group">
                                                <label for="nomor_tlp">Nomor Telepon:</label>
                                                <input type="number" class="form-control" id="nomor_tlp" name="nomor_tlp" required>
                                            </div>

                                            <!-- Input Text Field for Ruangan -->
                                            <div class="form-group">
                                                <label for="alamat">Alamat:</label>
                                                <input type="text" class="form-control" id="alamat" name="alamat" required>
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
                </div>
            </div>

        </div>
        <!-- /.container-fluid -->
    </section>

</div>

<?php include('includes/footer.php'); ?>