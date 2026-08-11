<?php
// koneksi database
include '../koneksi.php';

//Fungsi untuk mencegah inputan karakter yang tidak sesuai
include '../cekInput.php';
 
// menangkap data yang di kirim dari form
$namaVariabe = input($_POST['id_admin']);
$namaVariabel = input($_POST['username']);
$namaVariabel1 = input($_POST['password']);




// update data ke database
mysqli_query($koneksi,"UPDATE data_admin set username='$namaVariabel',password='$namaVariabel1' where id_admin='$namaVariabe'");


// mengalihkan halaman kembali ke beranda
header("location:../admin.php?pesan=ubah");
?>
