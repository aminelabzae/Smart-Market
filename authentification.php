<?php include('slices/header.php')?>
<main>
    <h2 style="text-align: center;">Authentification</h2>
    <form action="check-membre.php" method="post">
    <?php
        if(isset($_SESSION['error'])) {
            echo "<div class='error'>{$_SESSION['error']}</div>";
            $_SESSION['error']=null;
        }   
    ?>      
        <p>
            <div><label for="">Email</label></div>
            <div><input type="email" name="email" id="email" placeholder="Email" required="required"></div>
        </p>
        <p>
            <div><label for="">Mot de passe</label></div>
            <div><input type="password" name="password" id="password" placeholder="Mot de passe" required="required"></div>
        </p>
       
        <p>
            <button>Se connecter</button>
        </p>
    </form>
</main>
<?php include('slices/footer.php')?>
