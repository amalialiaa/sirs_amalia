<?php 
include('koneksii.php');
$koneksii = new database();

$action = $_GET['action'];
  if($action == "add"){
     $koneksii->user($_POST['username'],$_POST['password'],$_POST['role']);
     header('location:user.php');
    }elseif($action =="update"){
        $koneksii->edit_user($_POST['username'],$_POST['password'],$_POST['role']);
        header('location:user.php');
    }elseif($action =="delete"){
        $id = $_GET['id'];
        $koneksii->hapus($id);
        header('location:user.php');
    }
?>