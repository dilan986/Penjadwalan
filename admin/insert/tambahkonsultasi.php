<?php
// Koneksi database
include '../koneksi.php';

// Fungsi untuk mencegah inputan karakter yang tidak sesuai
include '../cekInput.php';

// Menangkap data yang dikirim dari form
$nama = input($_POST['nama']);
$id_advokat = input($_POST['id_advokat']);
$no_hp = input($_POST['no_hp']);
$tanggal_konsultasi = input($_POST['tanggal_konsultasi']);
$waktu_konsultasi = input($_POST['waktu_konsultasi']);
$status = input($_POST['status']);

// menginput data ke database
mysqli_query($koneksi, "INSERT into konsultasi values('','$nama','$id_advokat','$no_hp','$tanggal_konsultasi','$waktu_konsultasi','$status')");

// Mengalihkan halaman kembali ke halaman sebelumnya (misalnya index.php)
header("location: ../konsultasi.php?pesan=tambah");
exit(); // Hentikan eksekusi script setelah melakukan pengalihan halaman
