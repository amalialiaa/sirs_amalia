<?php 
include('koneksii.php');
$koneksii = new database();

$action = $_GET['action'];
  if($action == "add"){
     $koneksii->tambah_kamar($_POST['id_pasien'], $_POST['nama_kamar'], $_POST['jenis_kamar'] );
     header('location:kamar.php');
    }elseif($action =="update"){
      $koneksii->ubah_kamar($_POST['id_pasien'], $_POST['nama_kamar'], $_POST['jenis_kamar'], $_POST['id_kamar']);
        header('location:kamar.php');
    }elseif($action =="delete"){
        $id_kamar = $_GET['id'];
        $koneksii->delete_kamar($id_kamar);
        header('location:kamar.php');
    }
?> 