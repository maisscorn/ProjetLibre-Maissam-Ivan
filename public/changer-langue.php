<?php
// Reçoit le formulaire de choix de langue (dans la nav),
// enregistre la langue dans un cookie, puis renvoie sur la page d'origine.

require_once __DIR__ . '/../src/i18n/translations.php';

// Cette page ne sert qu'à traiter le formulaire (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

$langue = $_POST['language'] ?? '';

// On accepte seulement une langue qui existe dans le fichier de traduction
if (array_key_exists($langue, $translations)) {
    // Cookie 'language' valable 30 jours
    setcookie('language', $langue, time() + (30 * 24 * 60 * 60));
}

// Page où renvoyer l'utilisateur (envoyée par le formulaire).
// Sécurité : on accepte seulement une page de notre site, du type
// "index.php" ou "sport.php?id=3". Sans ce contrôle, quelqu'un pourrait
// créer un lien qui renvoie vers un site malveillant (« open redirect »).
$retour = $_POST['retour'] ?? '';
if (!preg_match('/^[a-z-]+\.php(\?id=[0-9]+)?$/', $retour)) {
    $retour = 'index.php';
}

header('Location: ' . $retour);
exit();
