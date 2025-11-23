<?php
$server="localhost";
$user="root";
$pwd="";
$db="forum";
try{
    $connection=new PDO("mysql:host=$server;dbname=$db",$user,$pwd);
    $connection->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    echo "Erreur : ".$e->getMessage();
}