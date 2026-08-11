<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// cek apakah yang mengakses halaman ini sudah login
if ($_SESSION['status'] != "login") {
    header("location:../login.php?pesan=bukanadmin");
}
include('includes/header.php');
include('includes/topbar.php');
include('includes/sidebar.php');
include '../assets/koneksi.php';
?>

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">HOME</h1>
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
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-3 col-6">
                            <!-- small box -->
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3></h3>
                                    <p>Admin</p>
                                </div>
                                <div class="icon">
                                    <i class="nav-icon fas fa-users fa-3x"></i>
                                </div>
                                <a href="admin.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <!-- small box -->
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3></h3>
                                    <p>Kegiatan</p>
                                </div>
                                <div class="icon">
                                    <i class="nav-icon fas fa-tasks fa-3x"></i>
                                </div>
                                <a href="kegiatan.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="col-lg-3 col-6">
                            <!-- small box -->
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3></h3>
                                    <p>Advokat</p>
                                </div>
                                <div class="icon">
                                    <i class="nav-icon fas fa-balance-scale fa-3x"></i>
                                </div>
                                <a href="advokat.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="col-lg-3 col-6">
                            <!-- small box -->
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3></h3>
                                    <p>Jadwal</p>
                                </div>
                                <div class="icon">
                                    <i class="nav-icon fas fa-calendar-alt fa-3x"></i>
                                </div>
                                <a href="jadwal.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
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