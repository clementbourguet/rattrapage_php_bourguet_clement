<?php

session_start();

include "utils/tool.php";
include "env.php";
include "utils/bdd.php";
include "model/user.php";

$message = register();

function register(): string
{

    if (isset($_POST["submit"])) {

        if (!empty($_POST["firstname"]) && !empty($_POST["lastname"]) && !empty($_POST["email"]) && !empty($_POST["password"])) {

            $firstname = sanitize($_POST["firstname"]);
            $lastname = sanitize($_POST["lastname"]);
            $email = sanitize($_POST["email"]);
            $password = sanitize($_POST["password"]);

            if (!isUserExistByEmail($email)) {

                $hash = password_hash($password, PASSWORD_DEFAULT);
                $user = [];
                $user["firstname"] = $firstname;
                $user["lastname"] = $lastname;
                $user["email"] = $email;
                $user["password"] = $hash;
                saveUser($user);
                return "le compte " . $email . " a été ajouté en BDD";
            } else {
                return "Le compte existe déja";
            }
        } else {
            return "Veuillez remplir tous les champs de formulaire";
        }
    }
    return "";
}

?>


<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/style.css">
    <title>s'inscrire</title>
</head>

<body>
    <header>
        <nav>
            <ul>
                <li><strong><a href="index.php" data-tooltip="Page Accueil">Accueil</a></strong></li>
            </ul>
            <?php if (isset($_SESSION["connected"])) : ?>
                <ul>
                    <li><a href="showAllNote.php" data-tooltip="afficher la liste">Liste des notes</a></li>
                    <li><a href="addNote.php" data-tooltip="Ajouter une note">Ajouter une note</a></li>
                    <li><a href="deconnexion.php" data-tooltip="Déconnexion">deconnexion</a></li>
                <?php else : ?>
                    <li><a href="register.php" data-tooltip="Créer un compte">Inscription</a></li>
                    <li><a href="connexion.php" data-tooltip="Se connecter">Connexion</a></li>
                <?php endif ?>
                </ul>
        </nav>
    </header>
    <main>
        <form action="" method="post" enctype="multipart/form-data">
            <h2>S'inscrire</h2>
            <p class="error"><?= $message ?? "" ?></p>
            <input type="text" name="firstname" placeholder="saisir le prénom" require>
            <input type="text" name="lastname" placeholder="saisir le nom" require>
            <input type="email" name="email" placeholder="saisir le mail" require>
            <input type="password" name="password" placeholder="saisir le password" require>
            <input type="submit" value="inscription" name="submit">
        </form>
    </main>
</body>

</html>