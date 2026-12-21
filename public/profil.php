<?php
require_once __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/session.php'; // session + $estConnecte + CSRF
require_once __DIR__ . '/../src/i18n/langue.php';   // langue choisie + textes traduits ($t)
use SportsNiches\Utilisateur;
use SportsNiches\UtilisateursManager;

// Autorisation : page réservée aux utilisateurs connectés (cours 08) → 401
if (!$estConnecte) {
    $raison = 'connexion';
    require __DIR__ . '/../src/partials/acces-refuse.php';
    exit();
}

// Utilisateur connecté ($utilisateurId vient de session.php)
$utilisateursManager = new UtilisateursManager();
$utilisateur = $utilisateursManager->getUtilisateur($utilisateurId);

$erreurs = [];
$succes = isset($_GET['ok']); // vrai après une modification réussie (PRG)

// on ne traite le formulaire que s'il a été envoyé (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Protection CSRF
    if (!verifierCsrf()) {
        $erreurs[] = $t['erreur_csrf'];
    }

    // 2. Récupération des saisies
    $prenom = trim($_POST['prenom'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $dateNaissance = trim($_POST['date_naissance'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // 3. Validation côté serveur (comme dans inscription.php, sans le mot de passe)
    if ($prenom === '' || mb_strlen($prenom) > 50) {
        $erreurs[] = $t['erreur_prenom'];
    }

    if ($nom === '' || mb_strlen($nom) > 50) {
        $erreurs[] = $t['erreur_nom'];
    }

    // La date doit exister et être au format AAAA-MM-JJ (format envoyé par <input type="date">)
    $date = DateTime::createFromFormat('Y-m-d', $dateNaissance);
    if ($date === false || $date->format('Y-m-d') !== $dateNaissance) {
        $erreurs[] = $t['erreur_date'];
    } elseif ($date > new DateTime()) {
        $erreurs[] = $t['erreur_date_futur'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
        $erreurs[] = $t['erreur_email'];
    }

    // l'e-mail ne doit pas appartenir à quelqu'un d'autre
    //    (garder son propre e-mail n'est pas une erreur, d'où la comparaison des id)
    $autre = $utilisateursManager->getUtilisateurParEmail($email);
    if ($autre !== null && $autre->getId() !== $utilisateurId) {
        $erreurs[] = $t['erreur_email_pris'];
    }   //

    if (count($erreurs) === 0) {
        $utilisateurModifie = new Utilisateur(
            $utilisateurId,
            $nom,
            $prenom,
            $dateNaissance,
            $email,
            $utilisateur->getMotDePasse(), // on garde l'ancien mot de passe
            $utilisateur->getRole()        // on garde l'ancien rôle
        );
        $utilisateursManager->updateUtilisateur($utilisateurModifie);

        // PRG : on redirige pour qu'un F5 ne renvoie pas le formulaire
        header('Location: profil.php?ok=1');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($t['profil_titre']) ?> | <?= htmlspecialchars($t['accueil_titre']) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="theme-sombre">
    <?php require __DIR__ . '/../src/partials/nav.php'; ?>

    <main class="contenu">
        <h1><?= htmlspecialchars($t['profil_titre']) ?></h1>

        <form class="formulaire" method="post" action="profil.php">
            <?php if ($succes) { ?>
                <p class="message-succes"><?= htmlspecialchars($t['profil_succes']) ?></p>
            <?php } ?>

            <?php foreach ($erreurs as $erreur) { ?>
                <p class="message-erreur"><?= htmlspecialchars($erreur) ?></p>
            <?php } ?>

            <!-- Jeton CSRF caché : sans lui, verifierCsrf() refuse le formulaire -->
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

            <!-- Pré-remplissage : ce qui a été tapé (en cas d'erreur), sinon la valeur en base -->
            <label for="prenom"><?= htmlspecialchars($t['inscription_prenom']) ?></label>
            <input type="text" id="prenom" name="prenom" maxlength="50" required
                value="<?= htmlspecialchars($prenom ?? $utilisateur->getPrenom()) ?>">

            <label for="nom"><?= htmlspecialchars($t['inscription_nom']) ?></label>
            <input type="text" id="nom" name="nom" maxlength="50" required
                value="<?= htmlspecialchars($nom ?? $utilisateur->getNom()) ?>">

            <label for="date_naissance"><?= htmlspecialchars($t['inscription_date']) ?></label>
            <input type="date" id="date_naissance" name="date_naissance" required
                value="<?= htmlspecialchars($dateNaissance ?? $utilisateur->getDateNaissance()) ?>">

            <label for="email"><?= htmlspecialchars($t['inscription_email']) ?></label>
            <input type="email" id="email" name="email" maxlength="255" required
                value="<?= htmlspecialchars($email ?? $utilisateur->getEmail()) ?>">

            <button class="bouton" type="submit"><?= htmlspecialchars($t['profil_bouton']) ?></button>
        </form>
    </main>
</body>

</html>
