<?php
// Koneksi database
include '../koneksi.php';

// Fungsi untuk mencegah inputan karakter yang tidak sesuai
include '../cekInput.php';

// Menangkap data yang dikirim dari form
$nama_advokat = input($_POST['nama_advokat']);
$nia = input($_POST['nia']);
$nomor_tlp = input($_POST['nomor_tlp']);
$alamat = input($_POST['alamat']);

// menginput data ke database
mysqli_query($koneksi, "INSERT into advokat values('','$nama_advokat','$nia','$nomor_tlp','$alamat')");

// Mengalihkan halaman kembali ke halaman sebelumnya (misalnya index.php)
header("location: ../advokat.php?pesan=tambah");
exit(); // Hentikan eksekusi script setelah melakukan pengalihan halaman
