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
                    <h1 class="m-0 text-dark">Kegiatan</h1>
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

                        <?php
                        function generateNomorPerkara($no)
                        {
                            // Buat format nomor perkara
                            $prefix = str_pad($no, 3, '0', STR_PAD_LEFT); // 3 digit angka
                            $jenisPerkara = 'Pdt.G'; // Jenis perkara (misalnya)
                            $tahun = date('Y'); // Tahun saat ini
                            $pengadilan = 'PN'; // Pengadilan (misalnya)

                            return $prefix . '/' . $jenisPerkara . '/' . $tahun . '/' . $pengadilan;
                        }

                        $no = 1;
                        $data = mysqli_query($koneksi, "SELECT * FROM kegiatan");
                        ?>
                        <table id="example1" class="table table-bordered table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th scope="col">No Perkara</th>
                                    <th scope="col">Tanggal</th>
                                    <th scope="col">Perkara</th>
                                    <th scope="col">Jenis Perkara</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                while ($d = mysqli_fetch_array($data)) {
                                ?>
                                    <tr>
                                        <td><?php echo generateNomorPerkara($no++); ?></td>
                                        <td><?php echo $d['tanggal']; ?></td>
                                        <td><?php echo $d['perkara']; ?></td>
                                        <td><?php echo $d['jenis_perkara']; ?></td>
                                        <td>
                                            <a href="editkegiatan.php?id_kegiatan=<?php echo ($d['id_kegiatan']); ?>" class="btn btn-warning btn-sm btn-flat">
                                                <i class="fa fa-edit"> EDIT </i>
                                            </a>
                                            <a href="delete/deletekegiatan.php?dg=<?php echo ($d['id_kegiatan']); ?>" class="btn btn-danger btn-sm btn-flat" onclick="return confirm('Yakin ingin menghapus data sekarang?');">
                                                <i class="fa fa-trash"> HAPUS </i>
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
                                        <h4 class="modal-title">Tambah Data Kegiatan</h4>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <!-- Modal body -->
                                    <div class="modal-body">
                                        <form method="post" action="insert/tambahkegian.php">
                                            <!-- Input Text Field for Perkara -->
                                            <div class="form-group">
                                                <label for="tanggal">Tanggal:</label>
                                                <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="perkara">Perkara:</label>
                                                <input type="text" class="form-control" id="perkara" name="perkara" required>
                                            </div>

                                            <!-- Input Text Field for Jenis Perkara -->
                                            <div class="form-group">
                                                <label for="jenis_perkara">Jenis Perkara:</label>
                                                <input type="text" class="form-control" id="jenis_perkara" name="jenis_perkara" required>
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
                    <!-- /.tabel -->
                </div>
            </div>
        </div>
</div>
</div>
</section>
</div>

<?php include('includes/footer.php'); ?>