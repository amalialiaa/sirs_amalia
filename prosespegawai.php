<?php 
include('koneksii.php');
$koneksii = new database();

$action = $_GET['action'];
  if($action == "add"){
     $koneksii->tambah_pegawai($_POST['nama_pegawai'],$_POST['no_hp'],$_POST['jk'],$_POST['alamat']);
     header('location:pegawai.php');
    }elseif($action =="update"){
        $koneksii->ubah_pegawai($_POST['nama_pegawai'],$_POST['no_hp'],$_POST['jk'],$_POST['alamat'],$_POST['id_pegawai']);
        header('location:pegawai.php');
    }elseif($action =="delete"){
        $id_pegawai = $_GET['id'];
        $koneksii->delete_pegawai($id_pegawai);
        header('location:pegawai.php');
    }
?> 