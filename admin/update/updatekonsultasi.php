<?php
// koneksi database
include '../koneksi.php';

//Fungsi untuk mencegah inputan karakter yang tidak sesuai
include '../cekInput.php';

// menangkap data yang di kirim dari form
$namaVariabe = input($_POST['id_konsultasi']);
$namaVariabee = input($_POST['id_advokat']);
$namaVariabel4 = input($_POST['nama']);
$namaVariabel = input($_POST['no_hp']);
$namaVariabel1 = input($_POST['waktu_konsultasi']);
$namaVariabel3 = input($_POST['status']);




// update data ke database
mysqli_query($koneksi, "UPDATE konsultasi set id_advokat='$namaVariabee',nama='$namaVariabel4',no_hp='$namaVariabel',waktu_konsultasi='$namaVariabel1',status='$namaVariabel3' where id_konsultasi='$namaVariabe'");


// mengalihkan halaman kembali ke beranda
header("location:../konsultasi.php?pesan=ubah");
