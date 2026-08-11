<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="">
    <meta name="author" content="">

    <title>Penjawalan</title>

    <!-- CSS FILES -->
    <link href="assets/user/css/bootstrap.min.css" rel="stylesheet">

    <link href="assets/user/css/bootstrap-icons.css" rel="stylesheet">

    <link href="assets/user/css/templatemo-kind-heart-charity.css" rel="stylesheet">
    <script src='assets/dist/dist/sweetalert2.all.min.js'></script>

    <!--

TemplateMo 581 Penjadwalan

https://templatemo.com/tm-581-kind-heart-charity

-->

</head>

<body id="section_1">
    <!-- Cek pesan notifikasi -->
    <?php
    include 'assets/koneksi.php';

    if (isset($_GET['pesan'])) {
        if ($_GET['pesan'] == "logout") {
            echo '
            <script>
                Swal.fire("Terimakasih", "Anda telah berhasil Logout", "success");
            </script>
        ';
        } elseif ($_GET['pesan'] == "tambah") {
            echo '
            <script>
                Swal.fire("Terimakasih", "Data berhasil diajukan", "success");
            </script>
        ';
        }
    }
    ?>

    <nav class="navbar navbar-expand-lg bg-light shadow-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <!-- <img src="images/logo.png" class="logo img-fluid" alt="Penjadwalan"> -->
                <span>
                    Penjadwalan
                    <!-- <small>Non-profit Organization</small> -->
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link click-scroll" href="index.php">Home</a>
                    </li>


                    <li class="nav-item">
                        <a class="nav-link click-scroll" href="#section_2">Advokat</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link click-scroll" href="#section_3">Jadwal</a>
                    </li>
                    <!-- 
                    <li class="nav-item">
                        <a class="nav-link click-scroll" href="#section_3">Causes</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link click-scroll" href="#section_4">Volunteer</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link click-scroll dropdown-toggle" href="#section_5" id="navbarLightDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">News</a>

                        <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="navbarLightDropdownMenuLink">
                            <li><a class="dropdown-item" href="news.php">News Listing</a></li>

                            <li><a class="dropdown-item" href="news-detail.php">News Detail</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link click-scroll" href="#section_6">Contact</a>
                    </li> -->

                    <li class="nav-item ms-3">
                        <a class="nav-link custom-btn custom-border-btn btn" href="login.php">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <section class="section-padding">
            <div class="container">
                <div class="row">

                    <div class="col-lg-10 col-12 text-center mx-auto">
                        <h2 class="mb-5">Selamat Datang</h2>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0">
                        <div class="featured-block d-flex justify-content-center align-items-center">
                            <a href="#section_3" class="d-block">
                                <img src="assets/user/images/icons/calendar.png" width="150px" height="150px" class="featured-block-image img-fluid" alt="">

                                <p class="featured-block-text"> <strong>Jadwal Sidang</strong></p>
                            </a>
                        </div>
                    </div>

                    <!-- The Modal Tambah data sidang -->
                    <div class="modal" id="myModaltambahsidang">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <!-- Modal Header -->
                                <div class="modal-header">
                                    <h4 class="modal-title">Form Data Jadwal Sidang</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <!-- Modal body -->
                                <div class="modal-body">
                                    <form method="post" action="insert/tambahjadwal.php">

                                        <!-- Input List Menu Dinamis-->
                                        <div class="form-group">
                                            <label for="id_ruangan">Ruangan :</label>
                                            <select name="id_ruangan" class="custom-select form-control" required>
                                                <option value="">Pilih Ruangan</option>
                                                <?php
                                                $data = mysqli_query($koneksi, "SELECT * FROM ruangan");
                                                while ($d = mysqli_fetch_array($data)) {
                                                    $selected = ($d['ruangan'] == "Dalam") ? "selected" : "";
                                                    echo '<option value="' . $d['id_ruangan'] . '" ' . $selected . '>' . $d['ruangan'] . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <!-- Input Text Field for Tanggal Sidang -->
                                        <div class="form-group">
                                            <label for="tanggal_sidang">Tanggal Sidang:</label>
                                            <input type="date" class="form-control" id="tanggal_sidang" name="tanggal_sidang" required>
                                        </div>

                                        <!-- Input Text Field for Jam -->
                                        <div class="form-group">
                                            <label for="jam">Jam:</label>
                                            <input type="time" class="form-control" id="jam" name="jam" required>
                                        </div>

                                        <!-- Input Text Field for Klien -->
                                        <div class="form-group">
                                            <label for="klien">Klien:</label>
                                            <input type="text" class="form-control" id="klien" name="klien" required>
                                        </div>
                                        <!-- Input Text Field for Klien -->
                                        <div class="form-group">
                                            <label for="no_hp">No Hp Klien:</label>
                                            <input type="number" class="form-control" id="no_hp" name="no_hp" required>
                                        </div>

                                        <!-- Input List Menu Dinamis-->
                                        <div class="form-group">
                                            <label for="id_kegiatan">Perkara :</label>
                                            <select name="id_kegiatan" class="custom-select form-control" required>
                                                <option value="">Pilih Perkara</option>
                                                <?php
                                                $data = mysqli_query($koneksi, "SELECT * FROM kegiatan");
                                                while ($d = mysqli_fetch_array($data)) {
                                                    $selected = ($d['perkara'] == "Dalam") ? "selected" : "";
                                                    echo '<option value="' . $d['id_kegiatan'] . '" ' . $selected . '>' . $d['perkara'] . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <!-- Input Text Field for Status -->
                                        <div class="form-group">
                                            <input type="hidden" class="form-control" id="status" value="menunggu" name="status" required>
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

                    <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0 mb-md-4">
                        <div class="featured-block d-flex justify-content-center align-items-center">
                            <a href="#section_2" class="d-block">
                                <img src="assets/user/images/icons/scales-of-justice.png" width="150px" height="150px" class="featured-block-image img-fluid" alt="">

                                <p class="featured-block-text"><strong>Advokat</strong> </p>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0 mb-md-4">
                        <div class="featured-block d-flex justify-content-center align-items-center">
                            <a href="#" class="d-block" data-bs-toggle="modal" data-bs-target="#myModaltambahkonsul">
                                <img src="assets/user/images/icons/blogging.png" width="150px" height="150px" class="featured-block-image img-fluid" alt="">

                                <p class="featured-block-text"><strong>Konsultasi</strong></p>
                            </a>
                        </div>
                    </div>

                    <!-- The Modal Tambah -->
                    <div class="modal" id="myModaltambahkonsul">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <!-- Modal Header -->
                                <div class="modal-header">
                                    <h4 class="modal-title">Form Data Jadwal Konsultasi</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <!-- Modal body -->
                                <div class="modal-body">
                                    <form method="post" action="insert/tambahkonsultasi.php">
                                        <!-- Input Text Field-->
                                        <div class="form-group">
                                            <label for="nama">Nama klien : </label>
                                            <input type="text" class="form-control" id="nama" name="nama" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="id_advokat">Nama Advokat :</label>
                                            <select name="id_advokat" class="custom-select form-control" required>
                                                <option value="">Pilih Advokat</option>
                                                <?php
                                                $data = mysqli_query($koneksi, "SELECT * FROM advokat");
                                                while ($d = mysqli_fetch_array($data)) {
                                                    $selected = ($d['nama_advokat'] == "Dalam") ? "selected" : "";
                                                    echo '<option value="' . $d['id_advokat'] . '" ' . $selected . '>' . $d['nama_advokat'] . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <!-- Input Text Field-->
                                        <div class="form-group">
                                            <label for="no_hp">Nomor HP : </label>
                                            <input type="text" class="form-control" id="no_hp" name="no_hp" required>
                                        </div>

                                        <!-- Input Text Field-->
                                        <div class="form-group">
                                            <label for="tanggal_konsultasi">Tanggal Konsultasi :</label>
                                            <input type="date" class="form-control" id="tanggal_konsultasi" name="tanggal_konsultasi" required>
                                        </div>

                                        <!-- Input Text Field-->
                                        <div class="form-group">
                                            <label for="waktu_konsultasi">Waktu Konsultasi : </label>
                                            <input type="time" class="form-control" id="waktu_konsultasi" name="waktu_konsultasi" required>
                                        </div>

                                        <!-- Input Text Field for Status -->
                                        <div class="form-group">
                                            <input type="hidden" class="form-control" id="status" value="menunggu" name="status" required>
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
        </section>


        <section class="section-padding section-bg" id="section_2">
            <div class="container">
                <div class="row">

                    <style>
                        h2 {
                            font-family: 'Times New Roman', Times, serif;
                        }
                    </style>
                    <div class="col-lg-12 col-12 text-center mb-4">
                        <h2>Advokat</h2>
                    </div>
                    <?php
                    $no = 1;
                    $data = mysqli_query($koneksi, "select * from advokat");
                    while ($d = mysqli_fetch_array($data)) {
                    ?>
                        <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0">
                            <div class="custom-block-wrap">
                                <!-- <img src="images/causes/group-african-kids-paying-attention-class.jpg" class="custom-block-image img-fluid" alt=""> -->

                                <div class="custom-block">
                                    <div class="custom-block-body">
                                        <h5 class="mb-3 text-center"><?php echo $d['nama_advokat']; ?></h5>


                                        <div class="d-flex align-items-center my-2">
                                            <p class="mb-0">
                                                <strong>NIA : </strong>
                                                <?php echo $d['nia']; ?>
                                            </p>
                                        </div>
                                        <div class="d-flex align-items-center my-2">
                                            <p class="mb-0">
                                                <strong>No Hp : </strong>
                                                <?php echo $d['nomor_tlp']; ?>
                                            </p>
                                        </div>
                                        <div class="d-flex align-items-center my-2">
                                            <p class="mb-0">
                                                <strong>Alamat : </strong>
                                                <?php echo $d['alamat']; ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php } ?>
                </div>
            </div>
        </section>

        <section class="section-padding" id="section_3">
            <div class="container">
                <div class="row">

                    <div class="col-lg-12 col-12 text-center mb-4">
                        <h2>Jadwal Sidang</h2>
                    </div>

                    <div class="col-lg-12 col-md-6 col-12 mb-4 mb-lg-0">
                        <div class="custom-block-wrap">
                            <div class="custom-block">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Tanggal Sidang</th>
                                            <th scope="col">Jam</th>
                                            <th scope="col">Klien</th>
                                            <th scope="col">Ruangan</th>
                                            <th scope="col">Perkara</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        $data = mysqli_query($koneksi, "SELECT * FROM jadwal JOIN ruangan ON jadwal.id_ruangan = ruangan.id_ruangan JOIN kegiatan ON jadwal.id_kegiatan = kegiatan.id_kegiatan WHERE status='Disetujui' OR status='Dibatalkan'");
                                        while ($d = mysqli_fetch_array($data)) {
                                        ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo $d['tanggal_sidang']; ?></td>
                                                <td><?php echo $d['jam']; ?></td>
                                                <td><?php echo $d['klien']; ?></td>
                                                <td><?php echo $d['ruangan']; ?></td>
                                                <td><?php echo $d['perkara']; ?></td>
                                            </tr>
                                        <?php } ?>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <br>
                <br>
                <div class="row">
                    <div class="col-lg-12 col-12 text-center mb-4">
                        <h2>Jadwal Konsultasi</h2>
                    </div>
                    <div class="col-lg-12 col-md-6 col-12 mb-4 mb-lg-0">
                        <div class="custom-block-wrap">
                            <div class="custom-block">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Nama</th>
                                            <th scope="col">Nama Advokat</th>
                                            <th scope="col">Nomor HP</th>
                                            <th scope="col">Tanggal Konsultasi</th>
                                            <th scope="col">Waktu Konsultasi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        $data = mysqli_query($koneksi, "SELECT * FROM konsultasi JOIN advokat ON konsultasi.id_advokat = advokat.id_advokat WHERE status='Disetujui' OR status='Dibatalkan'");
                                        while ($d = mysqli_fetch_array($data)) {
                                        ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo $d['nama']; ?></td>
                                                <td><?php echo $d['nama_advokat']; ?></td>
                                                <td><?php echo $d['no_hp']; ?></td>
                                                <td><?php echo $d['tanggal_konsultasi']; ?></td>
                                                <td><?php echo $d['waktu_konsultasi']; ?></td>
                                            </tr>
                                        <?php } ?>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            </div>
        </section>



    </main>

    <!-- JAVASCRIPT FILES -->
    <script src="assets/user/js/jquery.min.js"></script>
    <script src="assets/user/js/bootstrap.min.js"></script>
    <script src="assets/user/js/jquery.sticky.js"></script>
    <script src="assets/user/js/click-scroll.js"></script>
    <script src="assets/user/js/counter.js"></script>
    <script src="assets/user/js/custom.js"></script>

    <!-- DataTables -->
    <!-- <script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#example1').DataTable({
                responsive: false,
                autoWidth: false,
                // scrollX: true,
                // scrollY: '300px' // Ganti dengan tinggi yang diinginkan, seperti '300px' atau '50vh'
            });
        });
    </script> -->

</body>

</html>