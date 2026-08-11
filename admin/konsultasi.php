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
                    <h1 class="m-0 text-dark">KONSULTASI</h1>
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
                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title"></h3>
                        <div class="card-tools">
                            <a href="#" type="button" class="btn btn-primary btn-sm btn-flat" data-bs-toggle="modal" data-bs-target="#myModaltambah">
                                <i class="fa fa-plus"></i>
                                Tambah Data
                            </a>

                        </div>
                    </div>
                    <div class="card-body">

                        <!-- tabel -->
                        <table id="example1" class="table table-bordered table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Nama Advokat</th>
                                    <th scope="col">Nomor HP</th>
                                    <th scope="col">Tanggal Konsultasi</th>
                                    <th scope="col">Waktu Konsultasi</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $data = mysqli_query($koneksi, "select * from konsultasi JOIN advokat ON konsultasi.id_advokat = advokat.id_advokat");
                                while ($d = mysqli_fetch_array($data)) {
                                ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $d['nama']; ?></td>
                                        <td><?php echo $d['nama_advokat']; ?></td>
                                        <td><?php echo $d['no_hp']; ?></td>
                                        <td><?php echo $d['tanggal_konsultasi']; ?></td>
                                        <td><?php echo $d['waktu_konsultasi']; ?></td>
                                        <td><?php echo $d['status']; ?></td>
                                        <td>
                                            <a href="editkonsultasi.php?id_konsultasi=<?php echo ($d['id_konsultasi']); ?>" class="btn btn-warning btn-sm btn-flat">
                                                <i class="fa fa-edit"> EDIT </i>
                                            </a>
                                            <a href="delete/deletekonsultasi.php?dg=<?php echo ($d['id_konsultasi']); ?>" class="btn btn-danger btn-sm btn-flat" onclick="return confirm('Yakin ingin menghapus data sekarang?');">
                                                <i class="fa fa-trash"> HAPUS </i>
                                            </a>
                                            <?php
                                            $pesan = "Anda memiliki jadwal konsultasi hari ini.";
                                            $pesan_encoded = urlencode($pesan);
                                            ?>

                                            <a href="https://api.whatsapp.com/send?phone=62<?php echo $d['no_hp']; ?>&text=<?php echo $pesan_encoded; ?>" class="btn btn-success btn-sm btn-flat" target="_blank">
                                                <i class="fa fa-whatsapp"></i> Kirim Pesan
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>

                            </tbody>
                        </table>

                        <!-- The Modal Tambah -->
                        <div class="modal" id="myModaltambah">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                    <!-- Modal Header -->
                                    <div class="modal-header">
                                        <h4 class="modal-title">Tambah Data Konsultasi</h4>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <!-- Modal body -->
                                    <div class="modal-body">
                                        <form method="post" action="insert/tambahkonsultasi.php">
                                            <!-- Input Text Field-->
                                            <div class="form-group">
                                                <label for="nama">Nama Klien : </label>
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
                                            <!-- Input Text Field for Klien -->
                                            <div class="form-group">
                                                <label for="no_hp">No Hp Klien:</label>
                                                <input type="number" class="form-control" id="no_hp" name="no_hp" required>
                                            </div>

                                            <!-- Input Text Field-->
                                            <div class="form-group">
                                                <label for="tanggal_konsultasi">Tanggal Konsultasi: </label>
                                                <input type="date" class="form-control" id="tanggal_konsultasi" name="tanggal_konsultasi" required>
                                            </div>

                                            <!-- Input Text Field-->
                                            <div class="form-group">
                                                <label for="waktu_konsultasi">Waktu Konsultasi : </label>
                                                <input type="time" class="form-control" id="waktu_konsultasi" name="waktu_konsultasi" required>
                                            </div>

                                            <!-- Input Text Field for Status -->
                                            <div class="form-group">
                                                <label for="status">Status : </label>
                                                <select name="status" class="custom-select form-control" required>
                                                    <option value="">Disetujui</option>
                                                    <option value="">Dibatalkan</option>
                                                    <option value="">menunggu</option>
                                                   
                                                </select>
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

                        <!-- /.tabel -->
                    </div>
                </div>
            </div>

        </div>
        <!-- /.container-fluid -->
    </section>

</div>

<?php include('includes/footer.php'); ?>