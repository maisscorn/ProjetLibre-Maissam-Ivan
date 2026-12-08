<?php
// À inclure en haut de chaque page (après l'autoloader).
// Détermine la langue à afficher grâce au cookie 'language' (méthode du cours 07).

require_once __DIR__ . '/translations.php';

// Langue par défaut si aucun cookie n'existe encore
const DEFAULT_LANGUAGE = 'fr';

$language = DEFAULT_LANGUAGE;

// On utilise le cookie seulement s'il est défini ET que sa valeur
// est une langue qui existe dans $translations.
// Sans cette vérification, quelqu'un pourrait modifier son cookie
// avec une valeur bizarre et faire planter la page.
if (isset($_COOKIE['language']) && array_key_exists($_COOKIE['language'], $translations)) {
    $language = $_COOKIE['language'];
}

// Raccourci : $t contient les textes de la langue choisie.
// Dans les pages, on écrit simplement $t['nav_accueil'].
$t = $translations[$language];
