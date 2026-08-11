<?php
//Script ini disimpan dengan nama file sendiri. Misalkan insertAdmin.php
// koneksi database
include 'koneksi.php';

//Fungsi untuk mencegah inputan karakter yang tidak sesuai
include 'admin/cekInput.php';

// menangkap data yang di kirim dari form
$nama = input($_POST['nama']);
$username = input($_POST['username']);
$password = input($_POST['password']);

// menginput data ke database
mysqli_query($koneksi, "INSERT INTO tab_user VALUES (NULL, '$nama', '$username', '$password')");

// mengalihkan halaman kembali ke user.php
header("location:loginuser.php?pesan=silahkanlogin");
