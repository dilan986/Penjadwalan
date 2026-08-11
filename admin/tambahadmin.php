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
          <h1 class="m-0 text-dark">Tambah Admin</h1>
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
                <center>Tambah Data Admin</center>
              </h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form action="insert/tambahadmin.php" method="post">
              <div class="row">
                <div class="col-sm-6">
                  <!-- text input -->
                  <div class="form-group">
                    <label>Username</label>
                    <input name="username" class="form-control" type="text" placeholder="Username">
                  </div>
                </div>
                <div class="col-sm-6">
                  <!-- text input -->
                  <div class="form-group">
                    <label>Password</label>
                    <input name="password" class="form-control" type="password" placeholder="Password">
                  </div>
                </div>


              </div>
              <!-- /.card-body -->
              <div class="card-footer">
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