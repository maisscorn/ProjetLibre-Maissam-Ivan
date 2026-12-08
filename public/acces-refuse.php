<?php
require_once __DIR__ . '/../src/i18n/langue.php';
// Page « Accès refusé », réutilisée par toutes les pages protégées.
//
// Utilisation (en haut d'une page, après session.php et langue.php) :
//     $raison = 'connexion';   // ou 'admin'
//     require __DIR__ . '/../src/partials/acces-refuse.php';
//     exit();
//
// $raison = 'connexion' : visiteur pas connecté qui tape l'URL d'une page réservée
//                         → code 401 « Unauthorized » (on ne sait pas qui il est)
// $raison = 'admin'     : utilisateur connecté mais pas admin
//                         → code 403 « Forbidden » (on sait qui il est, mais il n'a pas le droit)

if ($raison === 'connexion') {
    $codeErreur = 401;
    $titreErreur = $t['acces_titre_connexion'];
    $texteErreur = $t['acces_texte_connexion'];
    $legendeImage = $t['acces_legende_connexion'];
} else {
    $codeErreur = 403;
    $titreErreur = $t['acces_titre_admin'];
    $texteErreur = $t['acces_texte_admin'];
    $legendeImage = $t['acces_legende_admin'];
}

// Le navigateur reçoit le bon code HTTP (visible dans l'onglet Réseau des outils de dév.)
http_response_code($codeErreur);
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($codeErreur . ' | ' . $titreErreur) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="theme-sombre">
    <?php require __DIR__ . '/nav.php'; ?>

    <!-- Même mise en page que « Se déconnecter » : texte à gauche, image à droite -->
    <main class="contenu deconnexion page-erreur">
        <div>
            <!-- Le gros numéro (401 ou 403) -->
            <p class="code-erreur"><?= htmlspecialchars($codeErreur) ?></p>
            <h1><?= htmlspecialchars($titreErreur) ?></h1>
            <p><?= htmlspecialchars($texteErreur) ?></p>

            <div class="actions-bienvenue">
                <?php if ($raison === 'connexion') { ?>
                    <!-- Visiteur : on lui propose de se connecter ou de s'inscrire -->
                    <a class="bouton" href="connexion.php"><?= htmlspecialchars($t['connexion_bouton']) ?></a>
                    <a class="bouton bouton-contour" href="index.php#inscription"><?= htmlspecialchars($t['connexion_inscrire']) ?></a>
                <?php } else { ?>
                    <!-- Utilisateur connecté sans droits : retour à l'accueil -->
                    <a class="bouton" href="index.php"><?= htmlspecialchars($t['acces_accueil']) ?></a>
                <?php } ?>
            </div>
        </div>

        <!-- L'image « Who is this bro » (l'intrus entouré en rouge), présentée comme une photo collée de travers,
             avec une petite légende drôle en dessous -->
        <figure class="carte-stop">
            <img src="img/intrus.jpg" alt="Un petit intrus entouré en rouge qui marche avec un groupe">
            <figcaption><?= htmlspecialchars($legendeImage) ?></figcaption>
        </figure>
    </main>

    <footer class="pied">
        <p><?= htmlspecialchars($t['pied']) ?></p>
    </footer>
</body>

</html>
