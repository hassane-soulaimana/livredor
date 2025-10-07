<?php
include "config/session.php";
include "config/serveur.php";

check_session_timeout();

require_login();

$id = $_SESSION['id'];

if (isset($_POST['envoyer'])) {
    $comm = $bdd->real_escape_string($_POST['comm']);
    $date = date('Y-m-d H:i:s');

    $stmt = $bdd->prepare("INSERT INTO commentaires (commentaire, id_utilisateurs, date) VALUES (?, ?, ?)");
    $stmt->bind_param("sis", $comm, $id, $date);
    if ($stmt->execute()) {
        $message = "Commentaire ajouté avec succès !";
    } else {
        $erreur = "Erreur lors de l'ajout du commentaire : " . $bdd->error;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Commentaires</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Neonderthaw&family=Qwigley&family=Dancing+Script&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/commentaire.css">
    <link rel="stylesheet" href="assets/css/index.css">
</head>

<body class="fond5">
    <?php include 'layout/header.php'; ?>

    <main class="main-wrap">
        <h2>Espace Commentaires</h2>

        <section class="comment-container">
            <form action="commentaire.php" method="post" class="comment-form">
                <label for="commentaire" class="comment-label">Laisser un commentaire :</label>
                <textarea name="comm" id="commentaire" rows="6" required></textarea>
                <div class="btn-row">
                    <button type="submit" name="envoyer" class="btn-envoyer">Envoyer</button>
                </div>
            </form>

            <?php if (isset($message)) : ?>
                <p class="message success"><?= htmlspecialchars($message) ?></p>
            <?php endif; ?>
            <?php if (isset($erreur)) : ?>
                <p class="message error"><?= htmlspecialchars($erreur) ?></p>
            <?php endif; ?>
        </section>
    </main>

    <?php include 'layout/footer.php'; ?>
</body>

</html>