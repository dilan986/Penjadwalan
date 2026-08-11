<?php
// koneksi database
include '../koneksi.php';

//Fungsi untuk mencegah inputan karakter yang tidak sesuai
include '../cekInput.php';
 
// menangkap data yang di kirim dari form
$namaVariabe = input($_POST['id_ruangan']);
$namaVariabel = input($_POST['ruangan']);




// update data ke database
mysqli_query($koneksi,"UPDATE ruangan set ruangan='$namaVariabel' where id_ruangan='$namaVariabe'");


// mengalihkan halaman kembali ke beranda
header("location:../ruangan.php?pesan=ubah");
