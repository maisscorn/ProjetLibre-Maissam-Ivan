<?php
// Début de chaque page : <!DOCTYPE>, <html> et <head> (cours 05).
// Variable à préparer AVANT le require (facultative) :
// - $titrePage : titre de la page, ex. $t['favoris_titre']
// Le fichier inclus voit les variables de la page ($titrePage, $language, $t).
// Si $titrePage n'existe pas (page d'accueil), on affiche seulement le nom du site.
$titreComplet = isset($titrePage)
    ? $titrePage . ' | ' . $t['accueil_titre']
    : $t['accueil_titre'];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titreComplet) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
