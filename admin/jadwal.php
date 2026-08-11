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
                    <h1 class="m-0 text-dark">Jadwal</h1>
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
                            <!-- <div class="dropdown">
                            <button class="dropbtn btn btn-dark">Pilih Tanggal</button>
                            <div class="dropdown-content">
                                <input type="date">
                            </div>
                        </div> -->
                        </div>
                    </div>

                    <div class="card-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Tanggal Sidang</th>
                                    <th scope="col">Jam</th>
                                    <th scope="col">Klien</th>
                                    <th scope="col">No Hp</th>
                                    <th scope="col">Ruangan</th>
                                    <th scope="col">Perkara</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $data = mysqli_query($koneksi, "SELECT * FROM jadwal JOIN ruangan ON jadwal.id_ruangan = ruangan.id_ruangan JOIN kegiatan ON jadwal.id_kegiatan = kegiatan.id_kegiatan");
                                while ($d = mysqli_fetch_array($data)) {
                                ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $d['tanggal_sidang']; ?></td>
                                        <td><?php echo $d['jam']; ?></td>
                                        <td><?php echo $d['klien']; ?></td>
                                        <td><?php echo $d['no_hp']; ?></td>
                                        <td><?php echo $d['ruangan']; ?></td>
                                        <td><?php echo $d['perkara']; ?></td>
                                        <td><?php echo $d['status']; ?></td>
                                        <td>
                                            <a href="editjadwal.php?id_jadwal=<?php echo ($d['id_jadwal']); ?>" class="btn btn-warning btn-sm btn-flat">
                                                <i class="fa fa-edit"> EDIT </i>
                                            </a>
                                            <a href="delete/deletejadwal.php?dg=<?php echo ($d['id_jadwal']); ?>" class="btn btn-danger btn-sm btn-flat" onclick="return confirm('Yakin ingin menghapus data sekarang?');">
                                                <i class="fa fa-trash"> HAPUS </i>
                                            </a>
                                            <?php
                                            $pesan = "Anda memiliki jadwal sidang hari ini.";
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
                                        <h4 class="modal-title">Tambah Data Jadwal</h4>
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
                                                <label for="status">Status:</label>
                                                <input type="text" class="form-control" id="status" name="status" required>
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
            </div>
        </div>
    </section>
</div>

<?php include('includes/footer.php'); ?>