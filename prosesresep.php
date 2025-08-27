<?php 
include('koneksii.php');
$koneksii = new database();

$action = $_GET['action'];
  if($action == "add"){
     $koneksii->tambah_resep($_POST['id_obat'], $_POST['diagnosa']);
     header('location:resep.php');
    }elseif($action =="update"){
        $koneksii->ubah_resep($_POST['id_obat'],$_POST['diagnosa'], $_POST['id_resep']);
        header('location:resep.php');
    }elseif($action =="delete"){
        $id_resep = $_GET['id'];
        $koneksii->delete_resep($id_resep);
        header('location:resep.php');
    }
?> 