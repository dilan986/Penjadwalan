<?php 
//Script ini disimpan dengan nama file sendiri. Misalkan insertAdmin.php
// koneksi database
include '../koneksi.php';

//Fungsi untuk mencegah inputan karakter yang tidak sesuai
include '../cekInput.php';
 
// menangkap data yang di kirim dari form
$fariabel1 = input($_POST['ruangan']);



// menginput data ke database
mysqli_query($koneksi,"insert into ruangan values('','$fariabel1')");

// mengalihkan halaman kembali ke index.php
header("location:../ruangan.php?pesan=tambah");
