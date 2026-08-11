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
                    <h1 class="m-0 text-dark">Edit Data Jadwal</h1>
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
                        $id_jadwal = $_GET['id_jadwal'];

                        // Query untuk mengambil data dari database berdasarkan id_jadwal
                        $sql = "SELECT * FROM jadwal WHERE id_jadwal='$id_jadwal'";
                        $result = mysqli_query($koneksi, $sql);
                        $data = mysqli_fetch_assoc($result); // Mengubah variabel $data menjadi $data_edit
                        ?>
                        <form action="update/updatejadwal.php" method="post">
                            <div class="row">
                                <div class="col-sm-6">
                                    <!-- Input Text Field for Ruangan -->
                                    <div class="form-group">
                                        <label for="id_ruangan">Ruangan:</label>
                                        <!-- Edit List Menu Dinamis-->
                                        <div class="input-group mb-2">
                                            <?php
                                            $data1 = mysqli_query($koneksi, "SELECT * FROM ruangan");
                                            echo "<select class='form-control' required name='id_ruangan'>";
                                            $existingid = $data['id_ruangan']; // Menggunakan $data_edit['id_ruangan'] sebagai nilai existingid
                                            while ($d1 = mysqli_fetch_array($data1)) {
                                                if ($existingid == $d1['id_ruangan']) {
                                                    echo "<option selected='selected' value='" . $d1['id_ruangan'] . "'>" . $d1['ruangan'] . "</option>";
                                                } else {
                                                    echo "<option value='" . $d1['id_ruangan'] . "'>" . $d1['ruangan'] . "</option>";
                                                }
                                            }
                                            echo "</select>";
                                            ?>

                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <!-- Input Date Field for Tanggal Sidang -->
                                    <div class="form-group">
                                        <label>Tanggal Sidang</label>
                                        <input name="tanggal_sidang" class="form-control" value="<?php echo $data['tanggal_sidang']; ?>" type="date">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <!-- Input Time Field for Jam -->
                                    <div class="form-group">
                                        <label>Jam</label>
                                        <input name="jam" class="form-control" value="<?php echo $data['jam']; ?>" type="time">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <!-- Input Text Field for Klien -->
                                    <div class="form-group">
                                        <label>Klien</label>
                                        <input name="klien" class="form-control" value="<?php echo $data['klien']; ?>" type="text">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <!-- Input Text Field for Klien -->
                                    <div class="form-group">
                                        <label>No Hp Klien</label>
                                        <input name="no_hp" class="form-control" value="<?php echo $data['no_hp']; ?>" type="text">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <!-- Input Text Field for Ruangan -->
                                    <div class="form-group">
                                        <label for="id_kegiatan">Perkara:</label>
                                        <!-- Edit List Menu Dinamis-->
                                        <div class="input-group mb-2">
                                            <?php
                                            $data2 = mysqli_query($koneksi, "SELECT * FROM kegiatan");
                                            echo "<select class='form-control' required name='id_kegiatan'>";
                                            $existingid = $data['id_kegiatan']; // Menggunakan $data_edit['id_kegiatan'] sebagai nilai existingid
                                            while ($d1 = mysqli_fetch_array($data2)) {
                                                if ($existingid == $d1['id_kegiatan']) {
                                                    echo "<option selected='selected' value='" . $d1['id_kegiatan'] . "'>" . $d1['perkara'] . "</option>";
                                                } else {
                                                    echo "<option value='" . $d1['id_kegiatan'] . "'>" . $d1['perkara'] . "</option>";
                                                }
                                            }
                                            echo "</select>";
                                            ?>

                                        </div>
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
                                <input type="hidden" name="id_jadwal" value="<?php echo $data['id_jadwal']; ?>">
                                <button type="submit" class="btn btn-info">SIMPAN</button>
                                <a href="jadwal.php" type="button" class="btn btn-danger float-right">Batal</a>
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