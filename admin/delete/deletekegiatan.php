<?php
// koneksi database
include '../koneksi.php';

//Fungsi untuk mencegah inputan karakter yang tidak sesuai
include '../cekInput.php';
 

// menangkap data id yang di kirim dari url
$namaVariabel = (input($_GET['dg']));
 
 
// menghapus data dari database
mysqli_query($koneksi,"DELETE from kegiatan where id_kegiatan='$namaVariabel'");
 
// mengalihkan halaman kembali ke index.php
header("location:../kegiatan.php?pesan=hapus");
