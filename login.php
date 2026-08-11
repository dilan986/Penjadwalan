<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Penjadwalan</title>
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

<style>
    body {
        font-family: "Arial", sans-serif;
    }

    h1 {
        font-family: "Times New Roman", serif;
    }

    b {
        font-family: "Times New Roman", serif;
        font-size: 50px;
    }
</style>

<body class="hold-transition login-page" style="background-color: lightblue;">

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
        } else if ($_GET['pesan'] == "bukanklien") {
        ?>

            <script>
                Swal.fire('Maaf', ' Anda Bukan Klien!', 'error')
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


    <div class="login-box">
        <div class="login-logo">
            <a href="index.php">
                <b>Penjadwalan</b>
            </a>
        </div>

        <!-- /.login-logo -->
        <div class="card" style="border: 2px; border-radius: 20px; padding: 10px; background-color: #f0f0f0;">
            <div class="card-body login-card-body" style="background-color: #f0f0f0;">
                <p class="login-box-msg">Sistem Informasi Penjadwalan</p>

                <form method="post" action="cek_login.php">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" name="username" autofocus placeholder="username">

                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" class="form-control" name="password" placeholder="password">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                    </div>





                    <div class="row">
                        <div class="col-8">

                        </div>
                        <!-- /.col -->
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary btn-block">Login</button>
                        </div>


                        <!-- /.col -->
                    </div>
                </form>
                <br>
                <!-- <p class=" text-center mb-1">
                    <a href="/register">Belum Punya Akun? Buat Akun!</a>
                </p> -->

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