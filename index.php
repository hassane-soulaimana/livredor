<?php
include "config/session.php";
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Neonderthaw&family=Qwigley&family=Dancing+Script&family=Merriweather&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/index.css">
    <title>Accueil - Livre d'or</title>
</head>

<body>
    <?php include 'layout/header.php'; ?>
    
    <article class="accueil-flex">
        <h1 class="titre-accueil">Livre d'or</h1>
        <div class="livre-accueil-image-bienvenue">
            <img src="assets/img/jdlaf.jpg" alt="Livre d'or avec auteur" />
            <p class="bienvenue-texte">Bienvenue dans notre Livre d'or ! Ici, vous pouvez partager vos impressions, vos encouragements ou simplement laisser un mot pour soutenir notre équipe. Vos messages resteront un souvenir précieux pour nous tous !</p>
        </div>

        <div class="livre-accueil-livre">
            <img src="assets/img/livre d'or.jpg" alt="Livre d'or illustré" />
            <div class="livre-accueil-desc">
                <p>Ce livre d'or recueille les mots, souvenirs et encouragements de tous ceux qui croisent notre chemin. Comme un carnet de voyage, il s'enrichit de vos histoires, de vos rêves et de vos sourires. Laissez-y votre trace, et contribuez à écrire une belle aventure humaine !</p>
            </div>
        </div>
    </article>

    <?php include 'layout/footer.php'; ?>

</body>

</html>