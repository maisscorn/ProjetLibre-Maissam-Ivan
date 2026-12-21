<?php
require_once __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/session.php'; // session + $estConnecte + $estAdmin + CSRF
require_once __DIR__ . '/../src/i18n/langue.php'; // langue choisie + textes traduits ($t)
use SportsNiches\CategoriesManager;
use SportsNiches\FavorisManager;
use SportsNiches\SportsManager;

$sportsManager = new SportsManager($language);
$categoriesManager = new CategoriesManager($language);

// Récupération de l'identifiant du sport dans l'URL (sport.php?id=3)
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
} else {
    $id = 0;
}


// Validation : un id doit être un nombre positif
if ($id <= 0) {
    http_response_code(400); // 400 Bad Request : l'id n'est pas valide
    echo htmlspecialchars($t['sport_id_invalide']);
    exit();
}

$sport = $sportsManager->getSport($id);

if ($sport === null) {
    http_response_code(404); // 404 Not Found : aucun sport avec cet id
    echo htmlspecialchars($t['sport_introuvable']);
    exit();
}

$categorie = $categoriesManager->getCategorie($sport->getIdCategorie());

// Images du sport (la maquette en affiche deux)
$images = $sportsManager->getImagesDuSport($sport->getId());

// Auteur du sport (null pour les sports ajoutés par l'équipe au départ)
$nomAuteur = $sportsManager->getNomAuteur($sport->getId());

// Le sport est-il dans les favoris de l'utilisateur connecté ?
$estFavori = false;
if ($estConnecte) {
    $favorisManager = new FavorisManager();
    $estFavori = $favorisManager->estFavori($utilisateurId, $sport->getId());
}

// Autres sports de la même catégorie (sans le sport actuel)
$autresSports = [];
foreach ($sportsManager->getSportsParCategorie($sport->getIdCategorie()) as $autre) {
    if ($autre->getId() !== $sport->getId()) {
        $autresSports[] = $autre;
    }
}

?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($sport->getNom()) ?> | <?= htmlspecialchars($t['accueil_titre']) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="theme-sombre">
    <?php require __DIR__ . '/../src/partials/nav.php'; ?>

    <main class="contenu page-sport">

        <!-- Haut : titre + infos à gauche, première image à droite -->
        <section class="sport-entete">
            <div>
                <h1><?= htmlspecialchars($sport->getNom()) ?></h1>

                <!-- Auteur : le nom vient de la base (saisi par l'utilisateur) → htmlspecialchars obligatoire -->
                <p class="auteur">
                    <?= htmlspecialchars($t['sport_auteur']) ?>
                    <strong><?= htmlspecialchars($nomAuteur ?? $t['sport_auteur_equipe']) ?></strong>
                </p>
                <p class="accroche"><?= htmlspecialchars($sport->getAccroche() ?? '') ?></p>

                <?php if ($estConnecte) { ?>
                    <div class="actions-sport">
                        <!-- Ajouter / retirer des favoris : formulaire POST avec le code CSRF -->
                        <form method="post" action="favori.php">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                            <input type="hidden" name="id_sport" value="<?= htmlspecialchars($sport->getId()) ?>">
                            <input type="hidden" name="action" value="<?= $estFavori ? 'retirer' : 'ajouter' ?>">
                            <input type="hidden" name="retour" value="sport.php?id=<?= htmlspecialchars($sport->getId()) ?>">
                            <button class="bouton <?= $estFavori ? 'bouton-contour' : '' ?>" type="submit">
                                <?= htmlspecialchars($estFavori ? $t['favoris_retirer'] : $t['favoris_ajouter']) ?>
                            </button>
                        </form>

                        <?php if ($estAdmin) { ?>
                            <!-- Admin seulement : lien vers la page de modification -->
                            <a class="bouton bouton-modifier" href="creer-sport.php?id=<?= htmlspecialchars($sport->getId()) ?>"><?= htmlspecialchars($t['sport_modifier_lien']) ?></a>
                        <?php } ?>
                    </div>
                <?php } ?>

                <ul class="infos-sport">
                    <li><?= htmlspecialchars($t['sport_categorie']) ?> <?= htmlspecialchars($categorie->getNom()) ?></li>
                    <li><?= htmlspecialchars($t['sport_origine']) ?> <?= htmlspecialchars($sport->getOrigine() ?? '') ?></li>
                    <li><?= htmlspecialchars($t['sport_joueurs']) ?> <?= htmlspecialchars($sport->getJoueurs() ?? '') ?></li>
                    <li><?= htmlspecialchars($t['sport_terrain']) ?> <?= htmlspecialchars($sport->getTerrain() ?? '') ?></li>
                    <li><?= htmlspecialchars($t['sport_contact']) ?> <?= htmlspecialchars($sport->getContact() ?? '') ?></li>
                </ul>

                <h2><?= htmlspecialchars($t['sport_description']) ?></h2>
                <p><?= htmlspecialchars($sport->getDescription()) ?></p>
            </div>

            <?php if (isset($images[0])) { ?>
                <img src="<?= htmlspecialchars($images[0]['url']) ?>" alt="<?= htmlspecialchars($images[0]['legende'] ?? '') ?>">
            <?php } ?>
        </section>

        <h2><?= htmlspecialchars($t['sport_regles']) ?></h2>
        <ul>
            <?php foreach ($sport->enListe($sport->getRegles()) as $regle) { ?>
                <li><?= htmlspecialchars($regle) ?></li>
            <?php } ?>
        </ul>

        <!-- Bas : deuxième image à gauche, matériel + qualités à droite -->
        <section class="sport-bas">
            <?php if (isset($images[1])) { ?>
                <img src="<?= htmlspecialchars($images[1]['url']) ?>" alt="<?= htmlspecialchars($images[1]['legende'] ?? '') ?>">
            <?php } ?>

            <div>
                <h2><?= htmlspecialchars($t['sport_materiel']) ?></h2>
                <ul>
                    <?php foreach ($sport->enListe($sport->getMateriel()) as $element) { ?>
                        <li><?= htmlspecialchars($element) ?></li>
                    <?php } ?>
                </ul>

                <h2><?= htmlspecialchars($t['sport_qualites']) ?></h2>
                <ul>
                    <?php foreach ($sport->enListe($sport->getQualites()) as $qualite) { ?>
                        <li><?= htmlspecialchars($qualite) ?></li>
                    <?php } ?>
                </ul>
            </div>
        </section>

        <?php if (count($autresSports) > 0) { ?>
            <h2><?= htmlspecialchars($t['sport_meme_categorie']) ?></h2>
            <div class="meme-categorie">
                <?php foreach ($autresSports as $autre) { ?>
                    <a class="bouton" href="sport.php?id=<?= htmlspecialchars($autre->getId()) ?>"><?= htmlspecialchars($autre->getNom()) ?></a>
                <?php } ?>
            </div>
        <?php } ?>
    </main>
</body>

</html>
