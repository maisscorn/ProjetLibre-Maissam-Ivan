<?php
require_once __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/session.php'; // session + $estConnecte + CSRF
require_once __DIR__ . '/../src/i18n/langue.php';   // langue choisie + textes traduits ($t)
use SportsNiches\CategoriesManager;
use SportsNiches\SportsManager;

// Autorisation : page réservée aux utilisateurs connectés (cours 08)
if (!$estConnecte) {
    header('Location: connexion.php');
    exit();
}

$sportsManager = new SportsManager($language);
$categoriesManager = new CategoriesManager($language);

// Sports favoris de l'utilisateur connecté (déjà triés par catégorie)
$favoris = $sportsManager->getSportsFavoris($utilisateurId);

// On range les favoris par catégorie : [idCategorie => [sport, sport, ...]]
$favorisParCategorie = [];
foreach ($favoris as $sport) {
    $favorisParCategorie[$sport->getIdCategorie()][] = $sport;
}

// Noms des catégories : [idCategorie => nom]
$nomsCategories = [];
foreach ($categoriesManager->getCategories() as $categorie) {
    $nomsCategories[$categorie->getId()] = $categorie->getNom();
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($t['favoris_titre']) ?> | <?= htmlspecialchars($t['accueil_titre']) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="theme-sombre">
    <?php require __DIR__ . '/../src/partials/nav.php'; ?>

    <main class="contenu">
        <h1><?= htmlspecialchars($t['favoris_titre']) ?></h1>

        <?php if (count($favoris) === 0) { ?>
            <!-- Aucun favori : message + lien vers les sports -->
            <div class="favoris-vide">
                <p><?= htmlspecialchars($t['favoris_vide']) ?></p>
                <a class="bouton" href="index.php#categories"><?= htmlspecialchars($t['favoris_decouvrir']) ?></a>
            </div>
        <?php } ?>

        <?php foreach ($favorisParCategorie as $idCategorie => $sports) { ?>
            <section class="groupe-favoris">
                <h2><?= htmlspecialchars($nomsCategories[$idCategorie] ?? '') ?></h2>

                <div class="grille-favoris">
                    <?php foreach ($sports as $sport) {
                        // Première image du sport (s'il en a une)
                        $images = $sportsManager->getImagesDuSport($sport->getId());
                    ?>
                        <article class="carte-favori">
                            <a href="sport.php?id=<?= htmlspecialchars($sport->getId()) ?>">
                                <?php if (isset($images[0])) { ?>
                                    <img src="<?= htmlspecialchars($images[0]['url']) ?>" alt="">
                                <?php } ?>
                            </a>

                            <div class="carte-favori-corps">
                                <h3><?= htmlspecialchars($sport->getNom()) ?></h3>
                                <p><?= htmlspecialchars($sport->getAccroche() ?? '') ?></p>

                                <div class="carte-favori-actions">
                                    <a class="bouton bouton-sombre" href="sport.php?id=<?= htmlspecialchars($sport->getId()) ?>"><?= htmlspecialchars($t['favoris_voir']) ?></a>

                                    <!-- Retirer des favoris : formulaire POST avec le code CSRF -->
                                    <form method="post" action="favori.php">
                                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                                        <input type="hidden" name="id_sport" value="<?= htmlspecialchars($sport->getId()) ?>">
                                        <input type="hidden" name="action" value="retirer">
                                        <input type="hidden" name="retour" value="favoris.php">
                                        <button class="bouton-texte" type="submit"><?= htmlspecialchars($t['favoris_retirer_court']) ?></button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    <?php } ?>
                </div>
            </section>
        <?php } ?>
    </main>

    <footer class="pied">
        <p><?= htmlspecialchars($t['pied']) ?></p>
    </footer>
</body>

</html>
