<?php
include "config/session.php";
include "config/serveur.php";

check_session_timeout();
$error = null;
$success = null;

if (isset($_SESSION['id'])) {
    header('Location: profil.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['password_re'] ?? '';

    if (empty($login) || empty($prenom) || empty($nom) || empty($password) || empty($confirm)) {
        $error = "Tous les champs sont obligatoires";
    } elseif (strlen($login) < 3) {
        $error = "Le login doit contenir au minimum 3 caractères";
    } elseif (strlen($password) < 8) {
        $error = "Le mot de passe doit contenir au minimum 8 caractères";
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/', $password)) {
        $error = "Le mot de passe doit contenir au moins : une minuscule, une majuscule, un chiffre et un caractère spécial (@$!%*?&)";
    } elseif ($password !== $confirm) {
        $error = "Les mots de passe ne correspondent pas";
    } else {

        $login = $bdd->real_escape_string($login);
        $prenom = $bdd->real_escape_string($prenom);
        $nom = $bdd->real_escape_string($nom);

        $check_stmt = $bdd->prepare("SELECT id FROM utilisateurs WHERE login = ?");
        $check_stmt->bind_param("s", $login);
        $check_stmt->execute();
        $result = $check_stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Ce login existe déjà, veuillez en choisir un autre";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Insereé un nouvel utilisateur
            $stmt = $bdd->prepare("INSERT INTO utilisateurs (login, prenom, nom, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $login, $prenom, $nom, $hash);

            if ($stmt->execute()) {
                $success = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
                // Redirection automatique après 3 secondes
                header("refresh:3;url=connexion.php");
            } else {
                $error = "Erreur lors de l'inscription : " . $bdd->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/inscription.css">
    <link rel="stylesheet" href="assets/css/index.css">
    <title>Inscription</title>
</head>

<body class="fond1">
    <?php include 'layout/header.php'; ?>
    <main>
        <h2>Formulaire d'inscription</h2>
        <section class="incueil">
            <form action="inscription.php" method="post">
                <table>
                    <tr>
                        <td><label for="nom">Nom * :</label></td>
                        <td><input type="text" name="nom" placeholder="Nom (obligatoire)" required minlength="2" value="<?= isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : '' ?>"></td>
                    </tr>
                    <tr>
                        <td><label for="prenom">Prénom * :</label></td>
                        <td><input type="text" name="prenom" placeholder="Prénom (obligatoire)" required minlength="2" value="<?= isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : '' ?>"></td>
                    </tr>
                    <tr>
                        <td><label for="login">Login * :</label></td>
                        <td><input type="text" name="login" placeholder="Login (min. 3 caractères)" required minlength="3" value="<?= isset($_POST['login']) ? htmlspecialchars($_POST['login']) : '' ?>"></td>
                    </tr>
                    <tr>
                        <td><label for="password">Mot de passe * :</label></td>
                        <td><input type="password" name="password" placeholder="Min. 8 caractères" required minlength="8"></td>
                    </tr>
                    <tr>
                        <td><label for="password_re">Confirmation * :</label></td>
                        <td><input type="password" name="password_re" placeholder="Confirmer mot de passe" required minlength="8"></td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <small style="color: #666; font-size: 0.9em;">
                                * Champs obligatoires<br>
                                Le mot de passe doit contenir : 8 caractères minimum, une majuscule, une minuscule, un chiffre et un caractère spécial (@$!%*?&)
                            </small>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td><input type="submit" value="S'inscrire" name="valider"></td>
                    </tr>
                </table>
            </form>

            <?php
            if ($error) {
                echo '<p class="error-message">' . htmlspecialchars($error) . "</p>";
            }
            if ($success) {
                echo '<p class="success-message">' . htmlspecialchars($success) . "<br><small>Redirection automatique vers la connexion...</small></p>";
            }
            ?>
        </section>
    </main>

    <?php include 'layout/footer.php'; ?>
</body>

</html>