<?php 
//Script ini diletakan pada halaman cekLogin.php
// mengaktifkan session php
session_start();

// menghubungkan dengan koneksi
include 'assets/koneksi.php';

//Fungsi untuk mencegah inputan karakter yang tidak sesuai
include 'cekInput.php'; 

// menangkap data yang dikirim dari form
$username = input($_POST['username']);
$password = input($_POST['password']);

// menyeleksi data admin dengan username dan password yang sesuai
$data = mysqli_query($koneksi,"SELECT * from data_admin where username='$username' and password='$password'");

// menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($data);

if($cek > 0){
	$_SESSION['username'] = $username;
	$_SESSION['status'] = "login";
	header("location:admin/index.php");
}else{
	header("location:login.php?pesan=gagal");
}
?>

