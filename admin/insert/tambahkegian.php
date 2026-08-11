<?php
// Koneksi database
include '../koneksi.php';

// Fungsi untuk mencegah inputan karakter yang tidak sesuai
include '../cekInput.php';

// Menangkap data yang dikirim dari form
$tanggal = input($_POST['tanggal']);
$perkara = input($_POST['perkara']);
$jenis_perkara = input($_POST['jenis_perkara']);

// menginput data ke database
mysqli_query($koneksi, "INSERT into kegiatan values('','$tanggal','$perkara','$jenis_perkara')");

// Mengalihkan halaman kembali ke halaman sebelumnya (misalnya index.php)
header("location: ../kegiatan.php?pesan=tambah");
exit(); // Hentikan eksekusi script setelah melakukan pengalihan halaman
