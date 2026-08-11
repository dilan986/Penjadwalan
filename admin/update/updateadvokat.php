<?php
// koneksi database
include '../koneksi.php';

//Fungsi untuk mencegah inputan karakter yang tidak sesuai
include '../cekInput.php';

// menangkap data yang di kirim dari form
$namaVariabe = input($_POST['id_advokat']);
$namaVariabel = input($_POST['nama_advokat']);
$namaVariabel1 = input($_POST['nia']);
$namaVariabel2 = input($_POST['nomor_tlp']);
$namaVariabel3 = input($_POST['alamat']);




// update data ke database
mysqli_query($koneksi, "UPDATE advokat set nama_advokat='$namaVariabel',nia='$namaVariabel1',nomor_tlp='$namaVariabel2',alamat='$namaVariabel3' where id_advokat='$namaVariabe'");


// mengalihkan halaman kembali ke beranda
header("location:../advokat.php?pesan=ubah");
