<?php
// Menghubungkan ke database
$conn = mysqli_connect("localhost", "root", "", "penjadwalan");

// Periksa koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Ambil data notifikasi dari tabel jadwal dengan status "menunggu"
$query_jadwal = "SELECT * FROM jadwal WHERE status='menunggu'";
$result_jadwal = mysqli_query($conn, $query_jadwal);
$notifikasi_jadwal = array();
$jumlah_notifikasi_jadwal = mysqli_num_rows($result_jadwal);

if ($jumlah_notifikasi_jadwal > 0) {
    while ($row = mysqli_fetch_assoc($result_jadwal)) {
        $klien = $row['klien'];
        $tanggal_sidang = $row['tanggal_sidang'];
        $notifikasi_jadwal[] = "Ada data baru masuk untuk jadwal sidang dengan nama klien: $klien dan tanggal sidang pada tanggal $tanggal_sidang.";
    }
}

// Ambil data notifikasi dari tabel konsultasi dengan status "menunggu"
$query_konsultasi = "SELECT * FROM konsultasi WHERE status='menunggu'";
$result_konsultasi = mysqli_query($conn, $query_konsultasi);
$notifikasi_konsultasi = array();
$jumlah_notifikasi_konsultasi = mysqli_num_rows($result_konsultasi);

if ($jumlah_notifikasi_konsultasi > 0) {
    while ($row = mysqli_fetch_assoc($result_konsultasi)) {
        $nama = $row['nama'];
        $waktu_konsultasi = $row['waktu_konsultasi'];
        $notifikasi_konsultasi[] = "Ada data baru masuk untuk jadwal konsultasi dengan nama: $nama dan jam konsultasi pada jam $waktu_konsultasi.";
    }
}

// Tutup koneksi ke database
mysqli_close($conn);
?>

<!-- Menampilkan notifikasi -->
<a class="dropdown-item" href="#"></a>
<?php
if ($jumlah_notifikasi_jadwal > 0 || $jumlah_notifikasi_konsultasi > 0) {
    echo '<a class="dropdown-item text-center" href="#">Ada ' . ($jumlah_notifikasi_jadwal + $jumlah_notifikasi_konsultasi) . ' Notifikasi baru</a>';

    // Menampilkan notifikasi dari tabel jadwal
    if ($jumlah_notifikasi_jadwal > 0) {
        echo '<br>';
        echo '<h6>Notifikasi data Jadwal : ' . ($jumlah_notifikasi_jadwal) . '</h6>';
        foreach ($notifikasi_jadwal as $notif) {
            echo '<a class="dropdown-item" href="#">' . $notif . '</a>';
        }
    }

    // Menampilkan notifikasi dari tabel konsultasi
    if ($jumlah_notifikasi_konsultasi > 0) {
        echo '<br>';
        echo '<h6>Notifikasi data Jadwal Konsultasi : ' . ($jumlah_notifikasi_konsultasi) . ' </h6>';
        foreach ($notifikasi_konsultasi as $notif) {
            echo '<a class="dropdown-item" href="#">' . $notif . '</a>';
        }
    }
} else {
    echo '<a class="dropdown-item" href="#">Tidak ada notifikasi</a>';
}
?>


<!-- Menampilkan jumlah notifikasi -->
<script>
    var notifikasiBadge = document.getElementById("notifikasiBadge");
    notifikasiBadge.textContent = "<?php echo ($jumlah_notifikasi_jadwal + $jumlah_notifikasi_konsultasi); ?>";
    if (<?php echo ($jumlah_notifikasi_jadwal + $jumlah_notifikasi_konsultasi); ?> > 0) {
        notifikasiBadge.style.display = "inline";
    } else {
        notifikasiBadge.style.display = "none";
    }
</script>