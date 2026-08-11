<?php
// koneksi database
include '../koneksi.php';

//Fungsi untuk mencegah inputan karakter yang tidak sesuai
include '../cekInput.php';

// menangkap data yang di kirim dari form
$namaVariabe = input($_POST['id_klien']);
$namaVariabel = input($_POST['nama']);
$namaVariabel1 = input($_POST['perkara']);
$namaVariabel2 = input($_POST['nomor_tlp']);
$namaVariabel3 = input($_POST['alamat']);




// update data ke database
mysqli_query($koneksi, "UPDATE klien set nama='$namaVariabel',perkara='$namaVariabel1',nomor_tlp='$namaVariabel2',alamat='$namaVariabel3' where id_klien='$namaVariabe'");


// mengalihkan halaman kembali ke beranda
header("location:../klien.php?pesan=ubah");
