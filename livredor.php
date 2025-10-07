<?php
include 'config/session.php';
include 'config/serveur.php';

check_session_timeout();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livre d'or</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="stylesheet" href="assets/css/livre-or.css">
</head>

<body class="fond4">
    <?php include 'layout/header.php'; ?>

    <main>
        <div class="parent">
            <div class="text">
                <h2>Livre d'or</h2>
                <table class="accueil-table-text">
                    <thead>
                        <tr>
                            <th>Pseudo</th>
                            <th>Commentaires</th>
                            <th>Date et Heure</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $req = mysqli_query($bdd, "SELECT commentaires.*, utilisateurs.login 
                                                   FROM commentaires 
                                                   INNER JOIN utilisateurs ON utilisateurs.id = commentaires.id_utilisateurs 
                                                   ORDER BY commentaires.date DESC");
                        $reponse = mysqli_fetch_all($req, MYSQLI_ASSOC);

                        foreach ($reponse as $comm) :
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($comm['login']) ?></td>
                                <td><?= htmlspecialchars($comm['commentaire']) ?></td>
                                <td><?= htmlspecialchars($comm['date']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <?php include 'layout/footer.php'; ?>

</body>

</html>