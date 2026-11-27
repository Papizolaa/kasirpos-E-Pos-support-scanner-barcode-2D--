<?php

date_default_timezone_set("Asia/Jakarta");
error_reporting(E_ALL);
ini_set('display_errors', 1);

	// sesuaikan dengan server anda
	$host 	= '127.0.0.1'; // host server
	$user 	= 'root';  // username server
	$pass 	= ''; // password server, kalau pakai xampp kosongin saja
	$dbname = 'db_kasir'; // nama database anda
  $port = '3307';
	
	try{
		$config = new PDO("mysql:host=$host;dbname=$dbname; port=$port", $user,$pass);
		//echo 'sukses';
	}catch(PDOException $e){
		echo 'KONEKSI GAGAL' .$e -> getMessage();
	}
	
	$view = 'fungsi/view/view.php'; // direktori fungsi select data
?>

