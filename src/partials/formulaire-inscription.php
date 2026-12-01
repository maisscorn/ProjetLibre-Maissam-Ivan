<?php
// Variables utilisées par ce formulaire (elles peuvent ne pas exister) :
// - $erreurs : tableau des messages d'erreur, rempli par inscription.php
// - $valeurs : ce que l'utilisateur avait tapé, pour ne pas tout lui faire retaper
// L'opérateur ?? donne une valeur par défaut si la variable n'existe pas.
$erreurs = $erreurs ?? [];
$valeurs = $valeurs ?? [];

// Message de succès quand inscription.php nous renvoie ici avec ?inscription=ok
$inscriptionReussie = isset($_GET['inscription']) && $_GET['inscription'] === 'ok';
?>
<!-- Section d'inscription, affichée en bas de la page d'accueil.
     Le formulaire envoie les données à inscription.php, qui fait le traitement. -->
<section class="section-inscription" id="inscription">
    <div class="contenu inscription-grille">
        <div>
            <h2><?= htmlspecialchars($t['inscription_titre']) ?></h2>
            <p><?= htmlspecialchars($t['inscription_intro']) ?></p>
            <ul>
                <li><?= htmlspecialchars($t['inscription_avantage_favoris']) ?></li>
                <li><?= htmlspecialchars($t['inscription_avantage_ajout']) ?></li>
            </ul>
        </div>

        <form class="formulaire" method="post" action="inscription.php">
            <?php if ($inscriptionReussie) { ?>
                <p class="message-succes"><?= htmlspecialchars($t['inscription_succes']) ?></p>
            <?php } ?>

            <!-- Liste des erreurs. htmlspecialchars par sécurité, même si les
                 messages sont écrits par nous. -->
            <?php foreach ($erreurs as $erreur) { ?>
                <p class="message-erreur"><?= htmlspecialchars($erreur) ?></p>
            <?php } ?>

            <!-- Chaque value="..." réaffiche la saisie précédente, échappée avec
                 htmlspecialchars pour éviter une attaque XSS. -->
            <label for="prenom"><?= htmlspecialchars($t['inscription_prenom']) ?></label>
            <input type="text" id="prenom" name="prenom" maxlength="50" required
                value="<?= htmlspecialchars($valeurs['prenom'] ?? '') ?>">

            <label for="nom"><?= htmlspecialchars($t['inscription_nom']) ?></label>
            <input type="text" id="nom" name="nom" maxlength="50" required
                value="<?= htmlspecialchars($valeurs['nom'] ?? '') ?>">

            <label for="date_naissance"><?= htmlspecialchars($t['inscription_date']) ?></label>
            <input type="date" id="date_naissance" name="date_naissance" required
                value="<?= htmlspecialchars($valeurs['date_naissance'] ?? '') ?>">

            <label for="email"><?= htmlspecialchars($t['inscription_email']) ?></label>
            <input type="email" id="email" name="email" maxlength="255" required
                value="<?= htmlspecialchars($valeurs['email'] ?? '') ?>">

            <!-- Le mot de passe n'est jamais réaffiché -->
            <label for="mot_de_passe"><?= htmlspecialchars($t['inscription_mdp']) ?></label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" required>

            <button class="bouton" type="submit"><?= htmlspecialchars($t['inscription_bouton']) ?></button>

            <p class="formulaire-note"><?= htmlspecialchars($t['inscription_deja']) ?> <a href="connexion.php"><?= htmlspecialchars($t['inscription_connexion']) ?></a></p>
        </form>
    </div>
</section>
