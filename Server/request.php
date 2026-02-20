<?php
session_start();
include "db.php";
if(isset($_POST['signup'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $pass = $_POST['pass'];
    $address = $_POST['address'];
    $Insert =$conn->prepare("insert into users(`id`,`username`,`email`,`password`,`address`) values (null,'$username','$email','$pass','$address')");
    $res =$Insert->execute();
    if($res){
        header("location:./../");

    }
    else{
        echo "failed";
    }

}else if(isset($_POST['login'])){
     $email = $_POST['email'];
    $pass = $_POST['pass'];
  $check =  $conn->prepare("select * from users where `email`='$email' and `password`='$pass'");
    $check->execute();
  $res =  $check->fetchAll();
  $id="";
  foreach($res as $r){
    $id = $r['id'];
  }

   if($check->rowCount() == 1){
    $_SESSION['user'] =["id"=>$id,"username"=>$username,"email"=>$email];
    header("location:./../");
   }
   else{
   header("location:./../?login=true");
   }

}
else if(isset($_POST['reply'])){
$reply =$_POST['reply'];
$uid= $_SESSION['user']['id'];
$q_id =$_POST['q-id'];
   $Insert =$conn->prepare("insert into answers(`id`,`answer`,`user_id`,`q_id`) values (null,'$reply','$uid','$q_id')");
    if($Insert->execute()){
        header("location:./../?q-detail=$q_id");
    }else{
        echo "reply failde";
    }
}
else if(isset($_POST['ask'])){
// $id =$_POST['id'];
$desc =$_POST['desc'];
$title =$_POST['title'];
$category =$_POST['category'];
$uid= $_SESSION['user']['id'];
   $Insert =$conn->prepare("insert into questions(`id`,`title`,`desc`,`user_id`,`cat_id`) values (null,'$title','$desc',$uid,$category)");
    if($Insert->execute()){
        header("location:./../");
    }else{
        echo "reply failde";
    }
}