<?php
// Ajoute ou retire un sport des favoris, puis renvoie sur la page d'origine.
// Reçoit le formulaire du bouton « Ajouter aux favoris » / « Retirer ».
require_once __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/session.php'; // session + $estConnecte + CSRF
use SportsNiches\FavorisManager;
use SportsNiches\SportsManager;

// Autorisation : il faut être connecté (cours 08)
if (!$estConnecte) {
    header('Location: connexion.php');
    exit();
}

// Seulement en POST, avec le bon code CSRF
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifierCsrf()) {
    header('Location: index.php');
    exit();
}

// (int) : l'id devient forcément un nombre
$idSport = (int) ($_POST['id_sport'] ?? 0);
$action = $_POST['action'] ?? '';

// On vérifie que le sport existe vraiment
$sportsManager = new SportsManager();
if ($idSport > 0 && $sportsManager->getSport($idSport) !== null) {
    $favorisManager = new FavorisManager();

    // On n'accepte que deux actions connues
    if ($action === 'ajouter') {
        $favorisManager->ajouterFavori($utilisateurId, $idSport);
    } elseif ($action === 'retirer') {
        $favorisManager->retirerFavori($utilisateurId, $idSport);
    }
}

header('Location: ' . pageDeRetour($_POST['retour'] ?? null));
exit();
