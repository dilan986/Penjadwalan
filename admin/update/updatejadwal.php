<?php
// koneksi database
include '../koneksi.php';

//Fungsi untuk mencegah inputan karakter yang tidak sesuai
include '../cekInput.php';
 
// menangkap data yang di kirim dari form
$namaVariabe = input($_POST['id_jadwal']);
$namaVariabel3 = input($_POST['id_ruangan']);
$namaVariabel = input($_POST['tanggal_sidang']);
$namaVariabel1 = input($_POST['jam']);
$namaVariabel2 = input($_POST['klien']);
$namaVariabel6 = input($_POST['no_hp']);
$namaVariabel4 = input($_POST['id_kegiatan']);
$namaVariabel5 = input($_POST['status']);




// update data ke database
mysqli_query($koneksi,"UPDATE jadwal set id_ruangan='$namaVariabel3', tanggal_sidang='$namaVariabel',jam='$namaVariabel1',klien='$namaVariabel2', no_hp='$namaVariabel6',id_kegiatan='$namaVariabel4',status='$namaVariabel5' where id_jadwal='$namaVariabe'");


// mengalihkan halaman kembali ke beranda
header("location:../jadwal.php?pesan=ubah");
