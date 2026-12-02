<!-- Section affichée en bas de l'accueil à la place du formulaire d'inscription,
     quand l'utilisateur est connecté. -->
<section class="section-inscription" id="inscription">
    <div class="contenu bienvenue">
        <h2><?= htmlspecialchars($t['bienvenue_titre']) ?>, <?= htmlspecialchars($_SESSION['prenom'] ?? '') ?> !</h2>
        <p><?= htmlspecialchars($t['bienvenue_texte']) ?></p>
        <div class="actions-bienvenue">
            <a class="bouton" href="favoris.php"><?= htmlspecialchars($t['nav_favoris']) ?></a>
            <a class="bouton bouton-contour" href="creer-sport.php"><?= htmlspecialchars($t['nav_ajouter']) ?></a>
        </div>
    </div>
</section>
