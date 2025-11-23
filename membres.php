<?php
session_start();
if(!isset($_SESSION['id']))
    header("location:authentification.php");
include('config/connect.php');
include('slices/header.php');
?>
<main>
    <h2>Liste des membres</h2>
    <table class="membres">
        <tr>
            <th>Identifiant</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Sexe</th>
            <th>Email</th>
            <th>Date inscription</th>
            <th>Action</th>
        </tr>
        
        <?php
        $query="select * from membre order by nom asc";
        $statement=$connection->prepare($query);
        $statement->execute();
        while($row=$statement->fetch()){
            $id=$row['id_membre'];
            echo "<tr>";
            echo "<td>{$row['id_membre']}</td>";
            echo "<td>{$row['nom']}</td>";
            echo "<td>{$row['prenom']}</td>";
            echo "<td>{$row['sexe']}</td>";
            echo "<td>{$row['email']}</td>";
            echo "<td>{$row['date_inscription']}</td>";
            echo "<td><a href='delete-membre.php?id=$id' class='delete' onclick='return confirmer()'>Supprimer</a></td>";
            echo "</tr>";
        }
        ?>
    </table>
    <script>
        function confirmer(){
            let ok=confirm('Êtes-vous sûr de vouloir supprimer?');
            return ok;
        }
    </script>
</main>