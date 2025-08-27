<?php 
include 'koneksii.php';
$koneksii = new database();
 
$aksi = $_GET['aksi'];
 if($aksi == "tambah"){
 	$koneksii->user($_POST['username'],$_POST['password'],$_POST['role']);
 	header("location:tampil.php");
 }elseif($aksi == "hapus"){ 	
 	$koneksii->hapus($_GET['id']);
	header("location:tampil.php");
 }elseif($aksi == "update"){
 	$koneksii->update($_POST['id'],$_POST['username'],$_POST['password'],$_POST['role']);
 	header("location:user.php");
 }
?>