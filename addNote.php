<?php
session_start();

include_once "env.php";
include_once "utils/bdd.php";
include_once "utils/tool.php";
include_once "model/note.php";
include_once "model/user.php";

$message = addNote();

function addNote(): string
{

    if (!isset($_SESSION["connected"])) {
        header("Location: index.php");
    }

    if (isset($_POST["submit"])) {
        if (!empty($_POST["title"]) && !empty($_POST["content"])) {

            $idUser = sanitize($_SESSION["idUser"]);
            $title = sanitize($_POST["title"]);
            $content = sanitize($_POST["content"]);

            $note = [];
            $note["title"] = $title;
            $note["content"] = $content;
            $note["idUser"] = $idUser;


            saveNote($note);

            return "La note a été ajoutée en BDD";
        } else {
            return "Veuillez remplir tous les champs du formulaire";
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
    <title>Ajouter une note</title>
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
            <h2>Ajouter une note</h2>
            <p class="error"><?= $message ?? "" ?></p>
            <input type="text" name="title" placeholder="saisir le titre" required>
            <textarea name="content" placeholder="saisir le contenu de la note" required></textarea>
            <input type="submit" value="Ajouter" name="submit">
        </form>
    </main>
</body>

</html>