<?php 
include('slices/header.php');
include('config/connect.php');
?>
<main>
    <?php
    if(isset($_SESSION['info'])){
        echo "<div class='info'>".$_SESSION['info']."</div>";
        $_SESSION['info']=null;
    }
    $query="select * from post as p join membre as m on p.id_membre=m.id_membre order by date_post desc";
    try{
        $statement=$connection->prepare($query);
        $statement->execute();
        while($row=$statement->fetch()){
            $id=$row['id_post'];
            echo "<div class='post'>";
                echo "<div class='header'>";
                echo "<div class='membre'>Publié par {$row['nom']} {$row['prenom']}</div>";
                echo "<div class='membre'>Le {$row['date_post']}</div>";
                echo "<hr>";
                echo "</div>";
                echo "<div class='body'>";
                echo "<div class='text'> {$row['texte']}</div>";
                if($row['photo'] !=null)
                echo "<div class='photo'><img src='uploads/{$row['photo']}' width='500'></div>";
                echo "<hr>";
                echo "<div class='lien'>Localisation de vendeur : {$row['lien']}</div>";
                echo "<div class='prix'>Prix : {$row['prix']} MAD</div>";
                echo "<div class='description'>Description : {$row['description']}</div>";
                echo "<hr>";
                echo "</div>";
                echo "<div class='footer'>";
               // if(isset($_SESSION['id']) && $_SESSION['id']==$row['id_membre']){
                    echo "<a href='supprimer-post.php?id=$id' class='delete' onclick='return confirmer()'>Supprimer</a>";
                    echo "<a href='modifier-post.php' class='update'>Modifier</a>";
                //}
               

                echo "</div>";
            echo "</div>";
        }
    }catch(PDOException $e){
        echo "Error : ".$e->getMessage();
    }
     ?>
</main>
<script>
    function confirmer(){
        return confirm('Confirmer la suppression');
    }
</script>
<?php include('slices/footer.php')?>
