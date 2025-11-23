<?php
session_start();
include('config/connect.php');
$texte=$_POST['texte'];
$photo_file=$_FILES['photo'];
$photo_name=$photo_file['name'];
$lien=$_POST['lien'];
$prix=$_POST['prix'];
$description=$_POST['description'];
try{
move_uploaded_file($photo_file['tmp_name'],__DIR__."/uploads/".$photo_name);
$query="insert into post(texte,photo,lien,prix,description,id_membre) 
values(:texte,:photo,:lien,:prix,:description,:id_membre)";
$statement=$connection->prepare($query);
$statement->bindParam(":texte",$texte);
$statement->bindParam(":photo",$photo_name);
$statement->bindParam(":lien",$_POST['lien']);
$statement->bindParam(":prix",$_POST['prix']);
$statement->bindParam(":description",$_POST['description']);
$statement->bindParam(":id_membre",$_SESSION['id']);

$statement->execute();

$_SESSION['info']="Post publié";
header("location:index.php");
}catch(PDOException $e){
    echo 'ERROR: ' . $e->getMessage();
}

?>