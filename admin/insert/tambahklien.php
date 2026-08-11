<?php
// Koneksi database
include '../koneksi.php';

// Fungsi untuk mencegah inputan karakter yang tidak sesuai
include '../cekInput.php';

// Menangkap data yang dikirim dari form
$nama = input($_POST['nama']);
$klien = input($_POST['klien']);
$nomor_tlp = input($_POST['nomor_tlp']);
$alamat = input($_POST['alamat']);

// menginput data ke database
mysqli_query($koneksi, "INSERT into klien values('','$nama','$klien','$nomor_tlp','$alamat')");

// Mengalihkan halaman kembali ke halaman sebelumnya (misalnya index.php)
header("location: ../klien.php?pesan=tambah");
exit(); // Hentikan eksekusi script setelah melakukan pengalihan halaman
