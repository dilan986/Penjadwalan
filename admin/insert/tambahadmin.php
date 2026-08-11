<?php 
//Script ini disimpan dengan nama file sendiri. Misalkan insertAdmin.php
// koneksi database
include '../koneksi.php';

//Fungsi untuk mencegah inputan karakter yang tidak sesuai
include '../cekInput.php';
 
// menangkap data yang di kirim dari form
$fariabel1 = input($_POST['username']);
$fariabel2 = input($_POST['password']);



// menginput data ke database
mysqli_query($koneksi,"insert into data_admin values('','$fariabel1','$fariabel2')");

// mengalihkan halaman kembali ke index.php
header("location:../admin.php?pesan=tambah");
?>