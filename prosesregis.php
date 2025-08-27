<?php 
include('koneksii.php');
$koneksii = new database();

$action = $_GET['action'];
  if($action == "add"){
     $koneksii->tambah_regis($_POST['tgl_daftar'],$_POST['no_daftar'],$_POST['keluhan']);
     header('location:registrasi.php');
    }elseif($action =="update"){
        $koneksii->ubah_regis($_POST['tgl_daftar'],$_POST['no_daftar'],$_POST['keluhan'],$_POST['id_registrasi']);
        header('location:registrasi.php');
    }elseif($action =="delete"){
        $id_registrasi = $_GET['id'];
        $koneksii->delete_regis($id_registrasi);
        header('location:registrasi.php');
    }
?> 