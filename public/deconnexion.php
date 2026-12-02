<?php
require_once __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/session.php'; // session + $estConnecte + CSRF
require_once __DIR__ . '/../src/i18n/langue.php';   // langue choisie + textes traduits ($t)

// Pas connecté : rien à déconnecter
if (!$estConnecte) {
    header('Location: index.php');
    exit();
}

// L'utilisateur a confirmé (bouton du formulaire ci-dessous, envoyé en POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifierCsrf()) {
    // On vide la session puis on la détruit (cours 08)
    $_SESSION = [];
    session_destroy();

    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($t['deconnexion_titre']) ?> | <?= htmlspecialchars($t['accueil_titre']) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="theme-sombre">
    <?php require __DIR__ . '/../src/partials/nav.php'; ?>

    <!-- Page de confirmation (maquette « Se déconnecter ») -->
    <main class="contenu deconnexion">
        <div>
            <h1><?= htmlspecialchars($t['deconnexion_titre']) ?></h1>
            <p><?= htmlspecialchars($t['deconnexion_texte']) ?></p>
            <p><strong><?= htmlspecialchars($t['deconnexion_question']) ?></strong></p>

            <!-- La déconnexion se fait en POST (avec le code CSRF), jamais avec un simple lien :
                 sinon un autre site pourrait nous déconnecter avec une simple image. -->
            <form method="post" action="deconnexion.php" class="actions-bienvenue">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                <button class="bouton" type="submit"><?= htmlspecialchars($t['deconnexion_bouton']) ?></button>
                <a class="bouton bouton-contour" href="index.php"><?= htmlspecialchars($t['annuler']) ?></a>
            </form>
        </div>

        <img src="img/bossaball-1.jpg" alt="">
    </main>
</body>

</html>
