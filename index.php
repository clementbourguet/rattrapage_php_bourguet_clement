<?php
session_start();
?>

<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/style.css">
    <title>rattrapage evaluation</title>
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
        <h1>Notes</h1>
        <img src="public/src/bloc_notes.png" alt="">
    </main>
</body>

</html>