<?php
// koneksi database
include '../koneksi.php';

//Fungsi untuk mencegah inputan karakter yang tidak sesuai
include '../cekInput.php';

// menangkap data yang di kirim dari form
$namaVariabe = input($_POST['id_kegiatan']);
$namaVariabel = input($_POST['tanggal']);
$namaVariabel1 = input($_POST['perkara']);
$namaVariabel2 = input($_POST['jenis_perkara']);




// update data ke database
mysqli_query($koneksi, "UPDATE kegiatan set tanggal='$namaVariabel',perkara='$namaVariabel1',jenis_perkara='$namaVariabel2' where id_kegiatan='$namaVariabe'");


// mengalihkan halaman kembali ke beranda
header("location:../kegiatan.php?pesan=ubah");
