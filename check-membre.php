<?php
session_start();
include('config/connect.php');
$email=$_POST['email'];
$password=$_POST['password'];
$query="select * from membre 
where email=:email and password=md5(:password)";
try{
   $statement=$connection->prepare($query);
   $statement->bindParam(":email",$email) ;
   $statement->bindParam(":password",$password) ;
   $statement->execute();
   if($row=$statement->fetch()){
    $_SESSION['id']=$row['id_membre'];
    header("location:index.php");
   }else{
    $_SESSION['error']="Email et/ou mot de passe invalide '";
    header("location:authentification.php");
   }
}catch(PDOException $e){
    echo "Error : ".$e->getMessage();
}
?>