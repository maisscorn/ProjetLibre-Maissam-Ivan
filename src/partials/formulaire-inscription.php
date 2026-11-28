<?php

// - $erreurs : tableau des messages d'erreur, rempli par inscription.php
// - $valeurs : ce que l'utilisateur avait tapé, pour ne pas tout lui faire retaper
// L'opérateur ?? donne une valeur par défaut si la variable n'existe pas.
$erreurs = $erreurs ?? [];
$valeurs = $valeurs ?? [];

// Message de succès quand inscription.php nous renvoie ici avec ?inscription=ok
$inscriptionReussie = isset($_GET['inscription']) && $_GET['inscription'] === 'ok';
?>
<!-- Section d'inscription, affichée en bas de la page d'accueil. Le formulaire envoie les données à inscription.php, qui fait le traitement. -->
<section class="section-inscription" id="inscription">
    <div class="contenu inscription-grille">
        <div>
            <h2>Inscription</h2>
            <p>Inscris-toi pour accéder à plus d'avantages :</p>
            <ul>
                <li>ta liste de sports favoris</li>
                <li>l'ajout de tes propres sports niches</li>
            </ul>
        </div>

        <form class="formulaire" method="post" action="inscription.php">
            <?php if ($inscriptionReussie) { ?>
                <p class="message-succes">Ton compte a bien été créé, tu peux maintenant te connecter.</p>
            <?php } ?>

            <!-- Liste des erreurs. htmlspecialchars par sécurité, même si les
                 messages sont écrits par nous. -->
            <?php foreach ($erreurs as $erreur) { ?>
                <p class="message-erreur"><?= htmlspecialchars($erreur) ?></p>
            <?php } ?>

            <!-- Chaque value="..." réaffiche la saisie précédente, échappée avec
                 htmlspecialchars pour éviter une attaque XSS. -->
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" maxlength="50" required
                value="<?= htmlspecialchars($valeurs['prenom'] ?? '') ?>">

            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" maxlength="50" required
                value="<?= htmlspecialchars($valeurs['nom'] ?? '') ?>">

            <label for="date_naissance">Date de naissance</label>
            <input type="date" id="date_naissance" name="date_naissance" required
                value="<?= htmlspecialchars($valeurs['date_naissance'] ?? '') ?>">

            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" maxlength="255" required
                value="<?= htmlspecialchars($valeurs['email'] ?? '') ?>">

            <!-- Le mot de passe n'est jamais réaffiché -->
            <label for="mot_de_passe">Mot de passe (8 caractères minimum)</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" required>

            <button class="bouton" type="submit">S'inscrire</button>

            <p class="formulaire-note">Déjà inscrit·e ? <a href="connexion.php">Se connecter</a></p>

        </form>
    </div>
</section>
