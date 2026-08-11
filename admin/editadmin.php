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

            $id_admin = $_GET['id_admin'];

            // Query untuk mengambil data dari database berdasarkan id_admin
            $sql = "SELECT * FROM data_admin WHERE id_admin='$id_admin'";
            $result = mysqli_query($koneksi, $sql);
            $data = mysqli_fetch_assoc($result);
            ?>
            <form action="update/updateadmin.php" method="post">
              <div class="row">
                <div class="col-sm-6">
                  <!-- text input -->
                  <div class="form-group">
                    <label>Username</label>
                    <input name="username" class="form-control" value="<?php echo $data['username']; ?>" type="text">
                  </div>
                </div>
                <div class="col-sm-6">
                  <!-- text input -->
                  <div class="form-group">
                    <label>Password</label>
                    <input name="password" class="form-control" value="<?php echo $data['password']; ?>" type="text">
                  </div>
                </div>


              </div>
              <!-- /.card-body -->
              <div class="card-footer">
                <input type="hidden" name="id_admin" value="<?php echo $data['id_admin']; ?>">
                <button type="submit" class="btn btn-info">SIMPAN</button>
                <a href="admin.php" type="button" class="btn btn-danger float-right">Batal</a>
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