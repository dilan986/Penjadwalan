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
                    <h1 class="m-0 text-dark">Edit Data Kegiatan</h1>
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

                        $id_kegiatan = $_GET['id_kegiatan'];

                        // Query untuk mengambil data dari database berdasarkan id_kegiatan
                        $sql = "SELECT * FROM kegiatan WHERE id_kegiatan='$id_kegiatan'";
                        $result = mysqli_query($koneksi, $sql);
                        $data = mysqli_fetch_assoc($result);
                        ?>
                        <form action="update/updatekegiatan.php" method="post">
                            <div class="row">
                                <div class="col-sm-6">
                                    <!-- Input Date Field for Tanggal Sidang -->
                                    <div class="form-group">
                                        <label>Tanggal Perkara</label>
                                        <input name="tanggal" class="form-control" value="<?php echo $data['tanggal']; ?>" type="date">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <!-- Input Text Field for Perkara -->
                                    <div class="form-group">
                                        <label>Perkara</label>
                                        <input name="perkara" class="form-control" value="<?php echo $data['perkara']; ?>" type="text">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <!-- Input Text Field for Klien -->
                                    <div class="form-group">
                                        <label>Jenis Perkara</label>
                                        <input name="jenis_perkara" class="form-control" value="<?php echo $data['jenis_perkara']; ?>" type="text">
                                    </div>
                                </div>

                            </div>

                            <!-- /.card-body -->
                            <div class="card-footer">
                                <input type="hidden" name="id_kegiatan" value="<?php echo $data['id_kegiatan']; ?>">
                                <button type="submit" class="btn btn-info">SIMPAN</button>
                                <a href="kegiatan.php" type="button" class="btn btn-danger float-right">Batal</a>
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