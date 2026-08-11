<?php
session_start();

// cek apakah yang mengakses halaman ini sudah login
if ($_SESSION['status'] != "login") {
    header("location:../login.php?pesan=bukanadmin");
}
include 'koneksi.php';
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
                    <h1 class="m-0 text-dark">Edit Data Advokat</h1>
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

                    <!-- /.card -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <!-- <center>Edit Data Kriteria</center> -->
                            </h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <?php

                        $id_advokat = $_GET['id_advokat'];

                        // Query untuk mengambil data dari database berdasarkan id_advokat
                        $sql = "SELECT * FROM advokat WHERE id_advokat='$id_advokat'";
                        $result = mysqli_query($koneksi, $sql);
                        $data = mysqli_fetch_assoc($result);
                        ?>
                        <form action="update/updateadvokat.php" method="post">
                            <div class="row">
                                <div class="col-sm-6">
                                    <!-- Input Date Field for Tanggal Sidang -->
                                    <div class="form-group">
                                        <label>Nama Advokat</label>
                                        <input name="nama_advokat" class="form-control" value="<?php echo $data['nama_advokat']; ?>" type="text">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <!-- Input Time Field for  -->
                                    <div class="form-group">
                                        <label>Nia</label>
                                        <input name="nia" class="form-control" value="<?php echo $data['nia']; ?>" type="number">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <!-- Input Text Field for  -->
                                    <div class="form-group">
                                        <label>Nomor Telepon</label>
                                        <input name="nomor_tlp" class="form-control" value="<?php echo $data['nomor_tlp']; ?>" type="number">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <!-- Input Text Field for  -->
                                    <div class="form-group">
                                        <label>Alamat</label>
                                        <input name="alamat" class="form-control" value="<?php echo $data['alamat']; ?>" type="text">
                                    </div>
                                </div>

                            </div>

                            <!-- /.card-body -->
                            <div class="card-footer">
                                <input type="hidden" name="id_advokat" value="<?php echo $data['id_advokat']; ?>">
                                <button type="submit" class="btn btn-info">SIMPAN</button>
                                <a href="advokat.php" type="button" class="btn btn-danger float-right">Batal</a>
                            </div>
                            <!-- /.card-footer -->
                        </form>

                    </div>
                    <!-- /.card -->


                </div>
            </div>

        </div>
        <!-- /.container-fluid -->
    </section>

</div>

<?php
include('includes/footer.php');
?>