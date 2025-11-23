<?php
include('config/connect.php');
$id=$_GET['id'];
$query="delete from membre where id_membre=:id";
try{
$statement=$connection->prepare($query);
$statement->bindParam(':id',$id);
$statement->execute();
header("location:membres.php");
}catch(PDOException $e){
    echo "Erreur, merci de transferer le message suivant au développeur : ".$e->getMessage();
}