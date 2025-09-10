<?php

session_start();

include "utils/tool.php";
include "env.php";
include "utils/bdd.php";
include "model/note.php";

if (!isset($_SESSION["connected"])) {
    header("Location: index.php");
}

$idUser = $_SESSION["idUser"];

$notes = findAllNote($idUser);

?>

<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/style.css">
    <title>Liste des Notes</title>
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
    <h2>Liste des Notes</h2>
    <main>
        <table class="striped">
            <thead>
                <th>Titre</th>
                <th>contenu</th>
                <th>Date de creation</th>
            </thead>

            <?php foreach ($notes as $note): ?>
                <tr>
                    <td><?= $note["title"] ?></td>
                    <td><?= $note["content"] ?></td>
                    <td><?= $note["created_at"] ?></td>
                </tr>
            <?php endforeach ?>
        </table>
    </main>
</body>

</html>