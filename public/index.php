<?php
require_once __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/session.php'; // session + $estConnecte + $estAdmin + CSRF
require_once __DIR__ . '/../src/i18n/langue.php'; // langue choisie + textes traduits ($t)
use SportsNiches\CategoriesManager;
use SportsNiches\SportsManager;

// Création des managers (les classes sont chargées par l'autoloader)
$categoriesManager = new CategoriesManager($language);
$sportsManager = new SportsManager($language);

// Récupération de toutes les catégories
$categories = $categoriesManager->getCategories();
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($t['accueil_titre']) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="theme-clair">
    <?php require __DIR__ . '/../src/partials/nav.php'; ?>

    <!-- Hero : image à gauche, présentation à droite -->
    <section class="hero">
        <img src="img/course-de-lits-1.jpg" alt="Course de lits">
        <div class="hero-texte">
            <h1><?= htmlspecialchars($t['accueil_titre']) ?></h1>
            <p><?= htmlspecialchars($t['accueil_intro']) ?></p>
            <a class="bouton" href="#categories"><?= htmlspecialchars($t['accueil_bouton']) ?></a>
        </div>
    </section>

    <main class="contenu">
        <h2 id="categories"><?= htmlspecialchars($t['accueil_categories']) ?></h2>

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

    <?php
    // Connecté : message de bienvenue. Pas connecté : formulaire d'inscription.
    if ($estConnecte) {
        require __DIR__ . '/../src/partials/bienvenue.php';
    } else {
        require __DIR__ . '/../src/partials/formulaire-inscription.php';
    }
    ?>

    <footer class="pied">
        <p><?= htmlspecialchars($t['pied']) ?></p>
    </footer>
</body>

</html>
