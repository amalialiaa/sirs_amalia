<?php 
include('koneksii.php');
$koneksii = new database();

$action = $_GET['action'];
  if($action == "add"){
     $koneksii->tambah_pembayaran($_POST['id_pasien'], $_POST['tgl_bayar'], $_POST['jenis_pembayaran']);
     header('location:pembayaran.php');
    }elseif($action =="update"){
        $koneksii->ubah_pembayaran($_POST['id_pasien'], $_POST['tgl_bayar'], $_POST['jenis_pembayaran'], $_POST['id_pembayaran']);
        header('location:pembayaran.php');
    }elseif($action =="delete"){
        $id_pembayaran = $_GET['id'];
        $koneksii->delete_pembayaran($id_pembayaran);
        header('location:pembayaran.php');
    }
?> 