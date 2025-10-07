<?php
include "config/session.php";
include "config/serveur.php";

check_session_timeout();
if (isset($_POST['login']) && isset($_POST['password'])) {
    $login = $_POST['login'];
    $password = $_POST['password'];

    $result = $bdd->query("SELECT * FROM utilisateurs WHERE login = '$login'");

    if ($result && $result->num_rows == 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['id'] = $user['id'];
            $_SESSION['login'] = $user['login'];
            $_SESSION['prenom'] = $user['prenom'];
            $_SESSION['nom'] = $user['nom'];

            header('Location: index.php');
            exit();
        }
    }

    $erreur = "Login ou mot de passe incorrect";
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
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="stylesheet" href="assets/css/connexion.css">
    <title>Livre d'or</title>
</head>

<body class="fond2">
    <?php include 'layout/header.php'; ?>
    <main>
        <h2>Connexion</h2>
        <section>
            <form action="connexion.php" method="post">
                <table>
                    <tr>
                        <td>
                            <label for="login">Login :</label>
                        </td>
                        <td>
                            <input type="text" name="login" placeholder="Login" value="">
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="password">Mot de passe :</label>
                        </td>
                        <td>
                            <input type="password" name="password" placeholder="Mot de passe" value="">
                        </td>
                    </tr>
                    <td></td>
                    <td>
                        <input type="submit" value="Valider" name="valid">
                    </td>
                </table>
            </form>
            <?php
            if (isset($erreur)) {
                echo '<p class="error-message">' . $erreur . "</p>";
            }
            ?>
        </section>
    </main>
    <?php include 'layout/footer.php'; ?>
</body>

</html>