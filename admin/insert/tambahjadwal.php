<?php
// Koneksi database
include '../koneksi.php';

// Fungsi untuk mencegah inputan karakter yang tidak sesuai
include '../cekInput.php';

// Menangkap data yang dikirim dari form
$id_ruangan = input($_POST['id_ruangan']);
$tanggal_sidang = input($_POST['tanggal_sidang']);
$jam = input($_POST['jam']);
$klien = input($_POST['klien']);
$no_hp = input($_POST['no_hp']);
$id_kegiatan = input($_POST['id_kegiatan']);
$status = input($_POST['status']);

// menginput data ke database
mysqli_query($koneksi, "INSERT into jadwal values('','$id_ruangan','$tanggal_sidang','$jam','$klien','$no_hp','$id_kegiatan','$status')");

// Mengalihkan halaman kembali ke halaman sebelumnya (misalnya index.php)
header("location: ../jadwal.php?pesan=tambah");
exit(); // Hentikan eksekusi script setelah melakukan pengalihan halaman
