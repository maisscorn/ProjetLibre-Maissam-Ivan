<?php

use SportsNiches\Utilisateur;
// À inclure en haut de chaque page (juste après l'autoloader).
// Démarre la session et prépare quelques variables utiles (méthode du cours 08).

session_start();

// Informations sur l'utilisateur connecté (null s'il n'est pas connecté)
$utilisateurId = $_SESSION['user_id'] ?? null;
$estConnecte = $utilisateurId !== null;
$estAdmin = $estConnecte && ($_SESSION['role'] ?? '') === Utilisateur::ROLE_ADMIN;

// ---------- Protection CSRF ----------
// Une attaque CSRF : un autre site pousse ton navigateur à envoyer un formulaire
// à notre site (ex. « supprimer ce sport ») sans que tu le saches.
// Parade : on génère un code secret aléatoire, stocké dans la session et caché
// dans chacun de nos formulaires. Un autre site ne peut pas connaître ce code.
if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf'];

// Vérifie que le formulaire reçu contient le bon code secret.
// hash_equals compare deux chaînes de façon sûre.
function verifierCsrf(): bool {
    return isset($_POST['csrf']) && hash_equals($_SESSION['csrf'], (string) $_POST['csrf']);
}

// Page de retour autorisée après une action (ex. "sport.php?id=3").
// On accepte seulement une page de notre site, pour éviter une redirection
// vers un site malveillant.
function pageDeRetour(?string $retour): string {
    if ($retour !== null && preg_match('/^[a-z-]+\.php(\?id=[0-9]+)?$/', $retour)) {
        return $retour;
    }
    return 'index.php';
}
