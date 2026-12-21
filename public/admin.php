<?php
require_once __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/session.php'; // session + $estConnecte + $estAdmin + CSRF
require_once __DIR__ . '/../src/i18n/langue.php';   // langue choisie + textes traduits ($t)
use SportsNiches\SportsManager;
use SportsNiches\UtilisateursManager;

// ---------- 1. Autorisations (cours 08) ----------

// Authentification : il faut être connecté
if (!$estConnecte) {
    // Pas connecté : page « Accès refusé » (code 401) avec les boutons pour se connecter
    $raison = 'connexion';
    require __DIR__ . '/../src/partials/acces-refuse.php';
    exit();
}

// Autorisation : il faut être administrateur (sinon 403 Forbidden)
if (!$estAdmin) {
    // Connecté mais pas admin : page « Accès refusé » (code 403 Forbidden, cours 08)
    $raison = 'admin';
    require __DIR__ . '/../src/partials/acces-refuse.php';
    exit();
}

$sportsManager = new SportsManager($language);
$utilisateursManager = new UtilisateursManager();

// ---------- 2. Changement de rôle d'un utilisateur ----------

$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierCsrf()) {
        $erreur = $t['erreur_csrf'];
    } else {
        // (int) : l'id devient forcément un nombre
        $idUtilisateur = (int) ($_POST['id_utilisateur'] ?? 0);
        $nouveauRole = $_POST['role'] ?? '';

        // On ne peut pas changer son propre rôle (pour ne pas perdre l'accès admin)
        if ($idUtilisateur === $utilisateurId) {
            $erreur = $t['admin_erreur_soi'];
        } else {
            try {
                $utilisateursManager->changerRole($idUtilisateur, $nouveauRole);
                header('Location: admin.php?role=ok');
                exit();
            } catch (InvalidArgumentException $e) {
                $erreur = $t['admin_erreur_role'];
            }
        }
    }
}

$succes = isset($_GET['role']) && $_GET['role'] === 'ok';

// ---------- 3. Données affichées ----------

$sports = $sportsManager->getSports();
$utilisateurs = $utilisateursManager->getUtilisateurs();
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($t['admin_titre']) ?> | <?= htmlspecialchars($t['accueil_titre']) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="theme-sombre">
    <?php require __DIR__ . '/../src/partials/nav.php'; ?>

    <main class="contenu">
        <h1><?= htmlspecialchars($t['admin_titre']) ?></h1>
        <p><?= htmlspecialchars($t['admin_intro']) ?></p>

        <?php if ($succes) { ?>
            <p class="message-succes"><?= htmlspecialchars($t['admin_succes']) ?></p>
        <?php } ?>

        <?php if ($erreur !== null) { ?>
            <p class="message-erreur"><?= htmlspecialchars($erreur) ?></p>
        <?php } ?>

        <!-- Gestion des sports : chaque ligne mène à la page de modification/suppression -->
        <section class="section-admin">
            <h2><?= htmlspecialchars($t['admin_sports']) ?> (<?= count($sports) ?>)</h2>

            <table class="tableau-admin">
                <thead>
                    <tr>
                        <th><?= htmlspecialchars($t['admin_nom']) ?></th>
                        <th><?= htmlspecialchars($t['admin_actions']) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sports as $sport) { ?>
                        <tr>
                            <td><?= htmlspecialchars($sport->getNom()) ?></td>
                            <td>
                                <a class="bouton bouton-sombre" href="sport.php?id=<?= htmlspecialchars($sport->getId()) ?>"><?= htmlspecialchars($t['admin_voir']) ?></a>
                                <a class="bouton bouton-modifier" href="creer-sport.php?id=<?= htmlspecialchars($sport->getId()) ?>"><?= htmlspecialchars($t['admin_modifier']) ?></a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>

        <!-- Gestion des utilisateurs : changement de rôle -->
        <section class="section-admin">
            <h2><?= htmlspecialchars($t['admin_utilisateurs']) ?> (<?= count($utilisateurs) ?>)</h2>

            <table class="tableau-admin">
                <thead>
                    <tr>
                        <th><?= htmlspecialchars($t['admin_nom']) ?></th>
                        <th><?= htmlspecialchars($t['inscription_email']) ?></th>
                        <th><?= htmlspecialchars($t['admin_role']) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($utilisateurs as $utilisateur) { ?>
                        <tr>
                            <td><?= htmlspecialchars($utilisateur->getPrenom() . ' ' . $utilisateur->getNom()) ?></td>
                            <td><?= htmlspecialchars($utilisateur->getEmail()) ?></td>
                            <td>
                                <?php if ($utilisateur->getId() === $utilisateurId) { ?>
                                    <!-- Son propre compte : pas de changement possible -->
                                    <?= htmlspecialchars($t['admin_role_' . $utilisateur->getRole()]) ?> (<?= htmlspecialchars($t['admin_vous']) ?>)
                                <?php } else { ?>
                                    <!-- Formulaire POST avec le code CSRF -->
                                    <form method="post" action="admin.php" class="form-role">
                                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                                        <input type="hidden" name="id_utilisateur" value="<?= htmlspecialchars($utilisateur->getId()) ?>">
                                        <select name="role">
                                            <option value="utilisateur" <?= $utilisateur->isAdmin() ? '' : 'selected' ?>><?= htmlspecialchars($t['admin_role_utilisateur']) ?></option>
                                            <option value="admin" <?= $utilisateur->isAdmin() ? 'selected' : '' ?>><?= htmlspecialchars($t['admin_role_admin']) ?></option>
                                        </select>
                                        <button class="bouton bouton-sombre" type="submit"><?= htmlspecialchars($t['admin_changer']) ?></button>
                                    </form>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer class="pied">
        <p><?= htmlspecialchars($t['pied']) ?></p>
    </footer>
</body>

</html>
