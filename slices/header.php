<?php session_start() ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum de discussion</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
    <header>
        <h1>Smart Market</h1>
    </header>
    <nav>
        <ul>
            <li><a href="index.php">Posts</a></li>
            <?php if(!isset($_SESSION['id'])){?>
            <li><a href="create-membre.php">Créer un compte</a></li>
            <li><a href="authentification.php">Se connecter</a></li>
            <?php }else{?>
            <li><a href="create-post.php">Créer un post</a></li>
            <li><a href="change-password.php">Changer mot de passe</a></li>
            <li><a href="logout.php">Se déconnecter</a></li>
            <?php }?>
        </ul>
    </nav>
