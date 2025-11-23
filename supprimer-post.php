<?php
include('config/connect.php');
$id=$_GET['id'];
$query="delete from post where id_post=:id";
try{
    $statement=$connection->prepare($query);
    $statement->bindParam(":id",$id);
    $statement->execute();
    header("location:index.php");
}catch(PDOException $e){
    echo "ERROR : ".$e->getMessage();
}
