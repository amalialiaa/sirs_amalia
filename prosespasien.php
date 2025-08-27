<?php 
include('koneksii.php');
$koneksii = new database();


$action = $_GET['action'];
  if($action == "add"){
     $koneksii->tambah_data($_POST['nama_pasien'],$_POST['alamat'],$_POST['jk'],$_POST['nohp'],$_POST['ttl']);
     header('location:pasien.php');
    }elseif($action =="update"){
        $koneksii->ubah_pasien($_POST['nama_pasien'],$_POST['nohp'],$_POST['jk'],$_POST['alamat'],$_POST['id_pasien'],$_POST['ttl']);
        header('location:pasien.php');
    }elseif($action =="delete"){
        $id_pasien = $_GET['id'];
        $koneksii->delete_data($id_pasien);
        header('location:pasien.php');
    }
?>  




