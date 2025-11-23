<?php
session_start();
include('config/connect.php');
$nom=$_POST['nom'];
$prenom=$_POST['prenom'];
$sexe=$_POST['sexe'];
$email=$_POST['email'];
$password=$_POST['password'];
try{
$query="insert into membre(nom,prenom,sexe,email,password) 
values(:nom,:prenom,:sexe,:email,md5(:password))";
$statement=$connection->prepare($query);
$statement->bindParam(":nom",$nom);
$statement->bindParam(":prenom",$prenom);
$statement->bindParam(":sexe",$sexe);
$statement->bindParam(":email",$email);
$statement->bindParam(":password",$password);
$statement->execute();
$_SESSION['id']=$connection->lastInsertId();
$_SESSION['info']="Votre compte a été bien créé";
header("location:index.php");
}catch(PDOException $e){
    echo 'ERROR: ' . $e->getMessage();
}

?>