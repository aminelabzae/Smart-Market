<?php include('slices/header.php')?>
<main>
    <h2 style="text-align: center;">Nouveau post</h2>
    <form action="store-post.php" method="post" enctype="multipart/form-data">
        <p>
            <textarea name="texte" placeholder="Texte de la publication"></textarea>
        </p>
        <p>
            <div><label for="">image</label></div>
            <div><input type="file" name="photo"></div>
            <div><input type="text" name="lien" placeholder="localisation de vendeur"></div>
            <div><input type="text" name="prix" placeholder="prix"></div>
            <div><input type="text" name="description" placeholder="description"></div>
        </p>

        <p>
            <button>Publier</button>
        </p>
    </form>
</main>
<?php include('slices/footer.php')?>
