<?php
require_once __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/session.php'; // session + $estConnecte
require_once __DIR__ . '/../src/i18n/langue.php';   // langue choisie + textes traduits ($t)
use SportsNiches\UtilisateursManager;

// Déjà connecté : pas besoin de cette page
if ($estConnecte) {
    header('Location: index.php');
    exit();
}

$erreur = null;
$email = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    // verifierConnexion (UtilisateursManager) :
    // - cherche l'utilisateur avec une requête préparée (pas d'injection SQL)
    // - compare le mot de passe avec password_verify
    $utilisateursManager = new UtilisateursManager();
    $utilisateur = $utilisateursManager->verifierConnexion($email, $motDePasse);

    if ($utilisateur !== null) {
        // Nouvel identifiant de session à la connexion : empêche un attaquant
        // de réutiliser un identifiant qu'il connaîtrait (« fixation de session »)
        session_regenerate_id(true);

        // On stocke l'id, le rôle et le prénom dans la session (cours 08)
        $_SESSION['user_id'] = $utilisateur->getId();
        $_SESSION['role'] = $utilisateur->getRole();
        $_SESSION['prenom'] = $utilisateur->getPrenom();

        header('Location: index.php');
        exit();
    }

    // Même message que l'e-mail soit inconnu ou le mot de passe faux :
    // on ne révèle pas quels e-mails ont un compte.
    $erreur = $t['connexion_erreur'];
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($t['connexion_titre']) ?> | <?= htmlspecialchars($t['accueil_titre']) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="theme-sombre">
    <?php require __DIR__ . '/../src/partials/nav.php'; ?>

    <main class="contenu inscription-grille">
        <div>
            <h1><?= htmlspecialchars($t['connexion_titre']) ?></h1>
            <p><?= htmlspecialchars($t['connexion_intro']) ?></p>
        </div>

        <form class="formulaire" method="post" action="connexion.php">
            <?php if ($erreur !== null) { ?>
                <p class="message-erreur"><?= htmlspecialchars($erreur) ?></p>
            <?php } ?>

            <label for="email"><?= htmlspecialchars($t['inscription_email']) ?></label>
            <input type="email" id="email" name="email" required value="<?= htmlspecialchars($email) ?>">

            <label for="mot_de_passe"><?= htmlspecialchars($t['inscription_mdp']) ?></label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>

            <button class="bouton" type="submit"><?= htmlspecialchars($t['connexion_bouton']) ?></button>

            <p class="formulaire-note">
                <?= htmlspecialchars($t['connexion_pas_compte']) ?>
                <a href="index.php#inscription"><?= htmlspecialchars($t['connexion_inscrire']) ?></a>
            </p>
        </form>
    </main>

    <footer class="pied">
        <p><?= htmlspecialchars($t['pied']) ?></p>
    </footer>
</body>

</html>
