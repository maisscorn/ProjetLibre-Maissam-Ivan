<?php
// Page actuelle (ex. "sport.php?id=3"), pour y revenir après le changement de langue.
// basename() garde seulement le nom du fichier et ce qui suit.
$pageActuelle = basename($_SERVER['REQUEST_URI']);
?>
<nav class="nav">
    <a class="nav-logo" href="index.php"><?= htmlspecialchars($t['accueil_titre']) ?></a>
    <ul>
        <li><a href="index.php"><?= htmlspecialchars($t['nav_accueil']) ?></a></li>
        <li><a href="index.php#categories"><?= htmlspecialchars($t['nav_sports']) ?></a></li>

        <?php if ($estConnecte) { ?>
            <!-- Liens réservés aux utilisateurs connectés ($estConnecte vient de session.php) -->
            <li><a href="favoris.php"><?= htmlspecialchars($t['nav_favoris']) ?></a></li>
            <li><a href="creer-sport.php"><?= htmlspecialchars($t['nav_ajouter']) ?></a></li>
            <li><a href="profil.php"><?= htmlspecialchars($t['nav_profil']) ?></a></li>
            <?php if ($estAdmin) { ?>
                <!-- Lien visible seulement par les administrateurs ($estAdmin vient de session.php) -->
                <li><a href="admin.php"><?= htmlspecialchars($t['nav_admin']) ?></a></li>
            <?php } ?>
            <!-- Se déconnecter en dernier -->
            <li><a href="deconnexion.php"><?= htmlspecialchars($t['nav_deconnexion']) ?></a></li>
        <?php } else { ?>
            <li><a href="index.php#inscription"><?= htmlspecialchars($t['nav_inscription']) ?></a></li>
        <?php } ?>

        <li>
            <!-- Choix de la langue : un petit formulaire avec un bouton par langue -->
            <form class="choix-langue" method="post" action="changer-langue.php">
                <input type="hidden" name="retour" value="<?= htmlspecialchars($pageActuelle) ?>">
                <?php // Un bouton par langue ; la langue active a la classe "actif" (mise en avant en CSS) 
                ?>
                <?php foreach (array_keys($translations) as $code) { ?>
                    <button type="submit" name="language" value="<?= htmlspecialchars($code) ?>"
                        class="<?= $code === $language ? 'actif' : '' ?>"
                        aria-label="<?= htmlspecialchars($t['nav_langue'] . ' : ' . $code) ?>">
                        <?= htmlspecialchars(strtoupper($code)) ?>
                    </button>
                <?php } ?>
            </form>
        </li>
    </ul>
</nav>
