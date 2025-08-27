<?php 
include('koneksii.php');
$koneksii = new database();

$action = $_GET['action'];
  if($action == "add"){
     $koneksii->tambah_dokter($_POST['nama_dokter'],$_POST['spesialis'],$_POST['jk'],$_POST['alamat']);
     header('location:dokter.php');
    }elseif($action =="update"){
        $koneksii->ubah_dokter($_POST['nama_dokter'],$_POST['spesialis'],$_POST['jk'],$_POST['alamat'], $_POST['id_dokter']);
        header('location:dokter.php');
    }elseif($action =="delete"){
        $id_dokter = $_GET['id'];
        $koneksii->delete_dokter($id_dokter);
        header('location:dokter.php');
    }
?> 