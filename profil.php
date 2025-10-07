<?php
include 'config/session.php';
require_once 'config/serveur.php';

check_session_timeout();

require_login();

$id = $_SESSION['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $login = $bdd->real_escape_string($_POST['login']);
    $prenom = $bdd->real_escape_string($_POST['prenom']);
    $nom = $bdd->real_escape_string($_POST['nom']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $password_update = '';
    if (!empty($password)) {
        if ($password !== $confirm_password) {
            $error = "Les mots de passe ne correspondent pas";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $password_update = ", password = '$hashed_password'";
        }
    }

    if (empty($error)) {
        $query = "UPDATE utilisateurs SET 
                 login = '$login', 
                 prenom = '$prenom', 
                 nom = '$nom'
                 $password_update
                 WHERE id = $id";

        if ($bdd->query($query)) {
            $_SESSION['login'] = $login;
            $_SESSION['prenom'] = $prenom;
            $_SESSION['nom'] = $nom;
            $message = "Profil mis à jour avec succès !";
        } else {
            $error = "Erreur lors de la mise à jour : " . $bdd->error;
        }
    }
}

$result = $bdd->query("SELECT * FROM utilisateurs WHERE id = $id");
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="stylesheet" href="assets/css/profil.css">
    <title>Profil</title>
    <link href="style.css" rel="stylesheet" />

</head>

<body>

    <?php include 'layout/header.php'; ?>


    <h1>Modifier mon profil</h1>

    <?php if (!empty($message)): ?>
        <p class="success"><?= $message ?></p>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Nom:</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($user['nom'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Prénom:</label>
            <input type="text" name="prenom" value="<?= htmlspecialchars($user['prenom'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Login:</label>
            <input type="text" name="login" value="<?= htmlspecialchars($user['login']) ?>" required>
        </div>
        <div class="form-group">
            <label>Nouveau mot de passe (laisser vide pour ne pas changer):</label>
            <input type="password" name="password">
        </div>
        <div class="form-group">
            <label>Confirmer le nouveau mot de passe:</label>
            <input type="password" name="confirm_password">
        </div>
        <button type="submit">Enregistrer</button>
    </form>
    <br>
    <br>

    <?php include 'layout/footer.php'; ?>

</body>

</html>