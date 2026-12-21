<?php
require_once __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/session.php'; // session + $estConnecte + $estAdmin + CSRF
require_once __DIR__ . '/../src/i18n/langue.php'; // langue choisie + textes traduits ($t)
require_once __DIR__ . '/../src/utils/mail.php'; // envoi d'e-mails (PHPMailer)
use SportsNiches\Utilisateur;
use SportsNiches\UtilisateursManager;

// Cette page ne sert qu'à traiter le formulaire (envoyé en POST).
// Si on y arrive autrement (en tapant l'adresse), on renvoie vers le formulaire.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#inscription');
    exit();
}

// 1. Récupération des saisies
// ?? '' : si un champ manque, on prend une chaîne vide (évite une erreur PHP)
// trim() : enlève les espaces au début et à la fin
$prenom = trim($_POST['prenom'] ?? '');
$nom = trim($_POST['nom'] ?? '');
$dateNaissance = trim($_POST['date_naissance'] ?? '');
$email = trim($_POST['email'] ?? '');
$motDePasse = $_POST['mot_de_passe'] ?? ''; // pas de trim : un espace peut faire partie du mot de passe

// 2. Validation côté serveur
// Les attributs required / maxlength du HTML ne suffisent pas :
// on peut les contourner facilement, donc on revérifie tout ici.
$erreurs = [];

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

if (mb_strlen($motDePasse) < 8) {
    $erreurs[] = $t['erreur_mdp'];
}

// 3. Si tout est valide, on enregistre l'utilisateur
$utilisateursManager = new UtilisateursManager();

if (count($erreurs) === 0) {
    // L'e-mail doit être unique (requête préparée dans le manager → pas d'injection SQL)
    if ($utilisateursManager->getUtilisateurParEmail($email) !== null) {
        $erreurs[] = $t['erreur_email_pris'];
    }
}

if (count($erreurs) === 0) {
    try {
        // On ne stocke JAMAIS le mot de passe en clair : password_hash le chiffre
        // de façon irréversible. Pour la connexion, on utilisera password_verify.
        $motDePasseHache = password_hash($motDePasse, PASSWORD_DEFAULT);

        $utilisateur = new Utilisateur(null, $nom, $prenom, $dateNaissance, $email, $motDePasseHache);
        $utilisateursManager->addUtilisateur($utilisateur);

        // E-mail de bienvenue
        // htmlspecialchars : le prénom va dans du HTML, on se protège des injections
        $prenomHtml = htmlspecialchars($prenom);
        $emailHtml = htmlspecialchars($email);
        $sujet = $t['mail_bienvenue_sujet'];
        $html = '<h1>' . sprintf($t['mail_bienvenue_titre'], $prenomHtml) . '</h1>'
            . '<p>' . sprintf($t['mail_bienvenue_compte'], "<b>$emailHtml</b>") . '</p>'
            . '<p>' . $t['mail_bienvenue_suite'] . '</p>';
        $texte = sprintf($t['mail_bienvenue_titre'], $prenom) . ' '
            . sprintf($t['mail_bienvenue_compte'], $email) . ' '
            . $t['mail_bienvenue_suite'];

        // Si l'e-mail ne part pas, l'inscription reste quand même valide
        envoyerEmail($email, "$prenom $nom", $sujet, $html, $texte);


        // Succès : on redirige vers l'accueil avec un message.
        // La redirection évite que le formulaire soit renvoyé si on rafraîchit la page.
        header('Location: index.php?inscription=ok#inscription');
        exit();
    } catch (InvalidArgumentException $e) {
        // Erreur de validation levée par le constructeur de Utilisateur
        $erreurs[] = $e->getMessage();
    } catch (PDOException $e) {
        // Erreur de base de données : on n'affiche pas le détail technique
        $erreurs[] = $t['erreur_serveur'];
    }
}

// 4. S'il y a des erreurs, on réaffiche le formulaire avec les messages
// et les valeurs déjà saisies (sauf le mot de passe).
$valeurs = [
    'prenom' => $prenom,
    'nom' => $nom,
    'date_naissance' => $dateNaissance,
    'email' => $email,
];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($t['inscription_titre']) ?> | <?= htmlspecialchars($t['accueil_titre']) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="theme-sombre">
    <?php require __DIR__ . '/../src/partials/nav.php'; ?>

    <?php require __DIR__ . '/../src/partials/formulaire-inscription.php'; ?>

    <footer class="pied">
        <p><?= htmlspecialchars($t['pied']) ?></p>
    </footer>
</body>

</html>
