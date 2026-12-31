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

// Retour à l'accueil
header('Location: index.php');
exit();
