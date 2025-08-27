<?php 
include('koneksii.php');
$koneksii = new database();

$action = $_GET['action'];
  if($action == "add"){
     $koneksii->tambah_obat($_POST['nama_obat'],$_POST['dosis'],$_POST['jenis_obat'],$_POST['aturan_minum'],$_POST['harga']);
     header('location:obat.php');
    }elseif($action =="update"){
        $koneksii->ubah_obat($_POST['nama_obat'],$_POST['dosis'],$_POST['jenis_obat'],$_POST['aturan_minum'],$_POST['harga'], $_POST['id_obat']);
        header('location:obat.php');
    }elseif($action =="delete"){
        $id_obat = $_GET['id'];
        $koneksii->delete_obat($id_obat);
        header('location:obat.php');
    }
?> 