<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>TOPSIS</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
    <script src='assets/dist/dist/sweetalert2.all.min.js'></script>
</head>

<body class="hold-transition login-page">
    <!-- <style>
        .login-page {
            background-image: url('assets/img/depan.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
        }
    </style> -->
    <div class="login-box">
        <!-- /.login-logo -->

        <!-- Cek pesan notifikasi -->
        <?php
        if (isset($_GET['pesan'])) {
            if ($_GET['pesan'] == "logout") { ?>

                <script>
                    Swal.fire('Terimakasih', 'Anda telah berhasil Logout', 'success')
                </script>

            <?php } else if ($_GET['pesan'] == "gagal") {
            ?>

                <script>
                    Swal.fire('Maaf', 'Login gagal! Username dan password salah!', 'error')
                </script>

            <?php
            } else if ($_GET['pesan'] == "bukanadmin") {
            ?>

                <script>
                    Swal.fire('Maaf', ' Anda Bukan Admin!', 'error')
                </script>

            <?php
            } else if ($_GET['pesan'] == "bukanpenduduk") {
            ?>

                <script>
                    Swal.fire('Maaf', ' Anda Bukan Penduduk Desa!', 'error')
                </script>

            <?php
            } else if ($_GET['pesan'] == "bukankepladesa") {
            ?>

                <script>
                    Swal.fire('Maaf', ' Anda Bukan Kepala Desa!', 'error')
                </script>

            <?php
            } else if ($_GET['pesan'] == "bukanrt") {
            ?>

                <script>
                    Swal.fire('Maaf', ' Anda Bukan Petugas RT!', 'error')
                </script>

            <?php
            } else if ($_GET['pesan'] == "bukanrw") {
            ?>

                <script>
                    Swal.fire('Maaf', ' Anda Bukan Petugas RW!', 'error')
                </script>

            <?php
            } else if ($_GET['pesan'] == "belum_login") {
            ?>

                <script>
                    Swal.fire('Maaf', 'Untuk mengakses halaman ini anda perlu login', 'error')
                </script>

        <?php
            }
        }
        ?>


        <div class="card">
            <div class="card-body login-card-body">
                <!-- <p class="login-box-msg">Sistem Pendukung Keputusan Pemeilihan Kelompok Tani
                    Terbaik Menggunakan Metode TOPSIS</p> -->
                <div class="login-logo">
                    <!-- <img src="assets/img/depan.jpg" alt="Logo" class="logo-img" width="50" height="50"> -->
                    <div class="col-12">
                        Daftar User
                    </div>
                </div>
                <form action="daftaruser.php" method="post">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" name="username" placeholder="Username">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" class="form-control" name="password" placeholder="Password">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <!-- /.col -->
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-block">Register</button>
                        </div>
                        <!-- /.col -->
                    </div>
                    <br>
                    <p class=" text-center mb-1">
                        <a href="loginuser.php">Sudah Punya Akun? Masuk!</a>
                    </p>
                </form>
                <br>

            </div>
            <!-- /.login-card-body -->
        </div>
    </div>
    <!-- /.login-box -->

    <!-- jQuery -->
    <script src="assets/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="assets/dist/js/adminlte.min.js"></script>

</body>

</html>