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
                    <h1 class="m-0 text-dark">Edit Data Admin</h1>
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

                        $id_konsultasi = $_GET['id_konsultasi'];

                        // Query untuk mengambil data dari database berdasarkan id_konsultasi
                        $sql = "SELECT * FROM konsultasi JOIN advokat ON konsultasi.id_advokat = advokat.id_advokat WHERE id_konsultasi='$id_konsultasi'";
                        $result = mysqli_query($koneksi, $sql);
                        $data = mysqli_fetch_assoc($result);
                        ?>
                        <form action="update/updatekonsultasi.php" method="post">
                            <div class="row">
                                <div class="col-sm-6">
                                    <!-- text input -->
                                    <div class="form-group">
                                        <label>Nama</label>
                                        <input name="nama" class="form-control" value="<?php echo $data['nama']; ?>" type="text">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <!-- Input Text Field for Ruangan -->
                                    <div class="form-group">
                                        <label for="id_advokat">Nama Advokat:</label>
                                        <!-- Edit List Menu Dinamis-->
                                        <div class="input-group mb-2">
                                            <?php
                                            $data1 = mysqli_query($koneksi, "SELECT * FROM advokat");
                                            echo "<select class='form-control' required name='id_advokat'>";
                                            $existingid = $data['id_advokat']; // Menggunakan $data_edit['id_advokat'] sebagai nilai existingid
                                            while ($d1 = mysqli_fetch_array($data1)) {
                                                if ($existingid == $d1['id_advokat']) {
                                                    echo "<option selected='selected' value='" . $d1['id_advokat'] . "'>" . $d1['nama_advokat'] . "</option>";
                                                } else {
                                                    echo "<option value='" . $d1['id_advokat'] . "'>" . $d1['nama_advokat'] . "</option>";
                                                }
                                            }
                                            echo "</select>";
                                            ?>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <!-- text input -->
                                    <div class="form-group">
                                        <label>Nomor HP</label>
                                        <input name="no_hp" class="form-control" value="<?php echo $data['no_hp']; ?>" type="number">
                                    </div>
                                </div>
                                <!-- text input -->
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Tanggal Konsultasi</label>
                                        <input name="tanggal_konsultasi" class="form-control" value="<?php echo $data['tanggal_konsultasi']; ?>" type="date">
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <!-- text input -->
                                <div class="form-group">
                                    <label>Waktu Konsultasi</label>
                                    <input name="waktu_konsultasi" class="form-control" value="<?php echo $data['waktu_konsultasi']; ?>" type="time">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <!-- Input Text Field for Status -->
                                <div class="form-group">
                                    <label>Status</label>
                                    <input name="status" class="form-control" value="<?php echo $data['status']; ?>" type="text">
                                </div>
                            </div>


                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer">
                        <input type="hidden" name="id_konsultasi" value="<?php echo $data['id_konsultasi']; ?>">
                        <button type="submit" class="btn btn-info">SIMPAN</button>
                        <a href="konsultasi.php" type="button" class="btn btn-danger float-right">Batal</a>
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