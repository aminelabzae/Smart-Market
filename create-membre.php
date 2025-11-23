<?php include('slices/header.php')?>
<main>
    <h2 style="text-align: center;">Nouveau membre</h2>
    <form action="store-membre.php" method="post">
        <p>
            <div><label for="">Nom</label></div>
            <div><input type="text" name="nom" id="nom" placeholder="Nom" required="required"></div>
        </p>
        <p>
            <div><label for="">Prénom</label></div>
            <div><input type="text" name="prenom" id="prenom" placeholder="Prénom" required="required"></div>
        </p>
        <p>
            <div><label for="">Sexe</label></div>
            <div><input type="radio" name="sexe" id="m" value="M" checked="checked">Masculin
           <input type="radio" name="sexe" id="f" value="F" >Féminin</div>
        </p>
        <p>
            <div><label for="">Email</label></div>
            <div><input type="email" name="email" id="email" placeholder="Email" required="required"></div>
        </p>
        <p>
            <div><label for="">Mot de passe</label></div>
            <div><input type="password" name="password" id="password" placeholder="Mot de passe" required="required"></div>
        </p>
        <p>
            <div><label for="">Confirmation de mot de passe</label></div>
            <div><input type="password" name="cpassword" id="cpassword" placeholder="Confirmation" required="required"></div>
        </p>
        <p>
            <button>Créer le compte</button>
        </p>
    </form>
</main>
<?php include('slices/footer.php')?>
