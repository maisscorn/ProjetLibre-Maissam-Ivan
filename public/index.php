<?php
require_once __DIR__ . '/../src/utils/autoloader.php';

// Création des managers (les classes sont chargées par l'autoloader)
$categoriesManager = new CategoriesManager();
$sportsManager = new SportsManager();

// Récupération de toutes les catégories
$categories = $categoriesManager->getCategories();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sports niches</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="theme-clair">
    <?php require __DIR__ . '/../src/partials/nav.php'; ?>

    <!-- Hero : image à gauche, présentation à droite -->
    <section class="hero">
        <img src="img/course-de-lits-1.jpg" alt="Course de lits">
        <div class="hero-texte">
            <h1>Sports niches</h1>
            <p>Un site pour partir à la rencontre de sports méconnus, insolites et très niches, parce que le sport ne se limite pas au football et au basket !</p>
            <a class="bouton" href="#categories">Découvrir</a>
        </div>
    </section>

    <main class="contenu">
        <h2 id="categories">Nos catégories</h2>

        <div class="grille-categories">
            <?php foreach ($categories as $categorie) { ?>
                <article class="carte-categorie">
                    <!-- Image avec le nom de la catégorie posé dessus -->
                    <div class="carte-image">
                        <img src="<?= htmlspecialchars($categorie->getImage() ?? '') ?>" alt="">
                        <h3><?= htmlspecialchars($categorie->getNom()) ?></h3>
                    </div>

                    <div class="carte-corps">
                        <p><?= htmlspecialchars($categorie->getDescription() ?? '') ?></p>

                        <!-- Les sports de la catégorie, en pastilles cliquables -->
                        <ul class="liste-pastilles">
                            <?php foreach ($sportsManager->getSportsParCategorie($categorie->getId()) as $sport) { ?>
                                <li>
                                    <a href="sport.php?id=<?= htmlspecialchars($sport->getId()) ?>"><?= htmlspecialchars($sport->getNom()) ?></a>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                </article>
            <?php } ?>
        </div>
    </main>

    <?php require __DIR__ . '/../src/partials/formulaire-inscription.php'; ?>

    <footer class="pied">
        <p>Projet réalisé dans le cadre du cours ProgServ2 – HEIG-VD.</p>
    </footer>
</body>

</html>
