<?php
require_once __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/session.php'; // session + $estConnecte + $estAdmin + CSRF
require_once __DIR__ . '/../src/i18n/langue.php';   // langue choisie + textes traduits ($t)
use SportsNiches\CategoriesManager;
use SportsNiches\Sport;
use SportsNiches\SportsManager;

// ---------- 1. Autorisations (cours 08) ----------

// Il faut être connecté pour ajouter un sport
if (!$estConnecte) {
    // Pas connecté : page « Accès refusé » (code 401) avec les boutons pour se connecter
    $raison = 'connexion';
    require __DIR__ . '/../src/partials/acces-refuse.php';
    exit();
}

// On travaille sur les textes en français (les colonnes _en ne sont pas modifiées ici)
$sportsManager = new SportsManager('fr');
$categories = (new CategoriesManager($language))->getCategories();

// Mode modification : creer-sport.php?id=3 (réservé aux admins)
$idModifie = (int) ($_GET['id'] ?? 0);
$sportModifie = null;

if ($idModifie > 0) {
    if (!$estAdmin) {
        // Connecté mais pas admin : page « Accès refusé » (code 403 Forbidden, cours 08)
        $raison = 'admin';
        require __DIR__ . '/../src/partials/acces-refuse.php';
        exit();
    }

    $sportModifie = $sportsManager->getSport($idModifie);

    if ($sportModifie === null) {
        http_response_code(404);
        echo htmlspecialchars($t['sport_introuvable']);
        exit();
    }
}

// ---------- 2. Valeurs du formulaire ----------

// Valeurs affichées dans les champs (vides pour une création)
$valeurs = [
    'nom' => '',
    'accroche' => '',
    'origine' => '',
    'joueurs' => '',
    'terrain' => '',
    'contact' => '',
    'description' => '',
    'regles' => '',
    'materiel' => '',
    'qualites' => '',
    'id_categorie' => 0,
];

// En modification, on pré-remplit avec le sport existant
if ($sportModifie !== null) {
    $valeurs = [
        'nom' => $sportModifie->getNom(),
        'accroche' => $sportModifie->getAccroche() ?? '',
        'origine' => $sportModifie->getOrigine() ?? '',
        'joueurs' => $sportModifie->getJoueurs() ?? '',
        'terrain' => $sportModifie->getTerrain() ?? '',
        'contact' => $sportModifie->getContact() ?? '',
        'description' => $sportModifie->getDescription(),
        'regles' => $sportModifie->getRegles(),
        'materiel' => $sportModifie->getMateriel() ?? '',
        'qualites' => $sportModifie->getQualites() ?? '',
        'id_categorie' => $sportModifie->getIdCategorie(),
    ];
}

// Champs courts (VARCHAR(255) en base), affichés comme « Origine : ____ »
$champsCourts = [
    'origine' => $t['sport_origine'],
    'joueurs' => $t['sport_joueurs'],
    'terrain' => $t['sport_terrain'],
    'contact' => $t['sport_contact'],
];

// Vérifie une image envoyée. Retourne :
// - null  si aucun fichier n'a été envoyé (les images sont facultatives)
// - false si le fichier n'est pas une image autorisée
// - l'extension ('jpg', 'png' ou 'webp') si tout est bon
function verifierImage(?array $fichier): string|false|null {
    if ($fichier === null || ($fichier['error'] ?? null) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    // Erreur d'envoi, ou fichier de plus de 2 Mo
    if (($fichier['error'] ?? null) !== UPLOAD_ERR_OK || $fichier['size'] > 2 * 1024 * 1024) {
        return false;
    }

    // mime_content_type lit le CONTENU du fichier (pas son nom, facile à truquer)
    $typesAutorises = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $type = mime_content_type($fichier['tmp_name']);

    return $typesAutorises[$type] ?? false;
}

// Liste des id de catégories existantes, pour valider le <select>
$idsCategories = [];
foreach ($categories as $categorie) {
    $idsCategories[] = $categorie->getId();
}

$erreurs = [];
$demandeSuppression = false;

// ---------- 3. Traitement du formulaire ----------

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'enregistrer';

    if (!verifierCsrf()) {
        $erreurs[] = $t['erreur_csrf'];
    } elseif ($action === 'supprimer' || $action === 'confirmer-suppression') {
        // Suppression : seulement un admin, et seulement un sport existant
        if (!$estAdmin || $sportModifie === null) {
            $raison = 'admin';
            require __DIR__ . '/../src/partials/acces-refuse.php';
            exit();
        }

        if ($action === 'supprimer') {
            // 1er clic : on affiche une demande de confirmation
            $demandeSuppression = true;
        } else {
            // 2e clic (confirmation) : suppression réelle (requête préparée)
            $sportsManager->removeSport($sportModifie->getId());
            header('Location: index.php');
            exit();
        }
    } else {
        // Récupération des saisies. (string) évite une erreur si quelqu'un
        // envoie un tableau à la place d'un texte ; trim enlève les espaces autour.
        foreach (array_keys($valeurs) as $champ) {
            $valeurs[$champ] = trim((string) ($_POST[$champ] ?? ''));
        }
        $valeurs['id_categorie'] = (int) $valeurs['id_categorie'];

        // Validation côté serveur (les limites correspondent aux colonnes de la base)
        if ($valeurs['nom'] === '' || mb_strlen($valeurs['nom']) > 100) {
            $erreurs[] = $t['erreur_sport_nom'];
        } elseif ($sportsManager->nomExiste($valeurs['nom'], $sportModifie?->getId())) {
            $erreurs[] = $t['erreur_sport_nom_pris'];
        }

        foreach (['accroche', 'origine', 'joueurs', 'terrain', 'contact'] as $champ) {
            if (mb_strlen($valeurs[$champ]) > 255) {
                $erreurs[] = $t['erreur_sport_court'];
                break;
            }
        }

        if ($valeurs['description'] === '') {
            $erreurs[] = $t['erreur_sport_description'];
        }

        if ($valeurs['regles'] === '') {
            $erreurs[] = $t['erreur_sport_regles'];
        }

        // La catégorie doit être une de celles qui existent
        if (!in_array($valeurs['id_categorie'], $idsCategories, true)) {
            $erreurs[] = $t['erreur_sport_categorie'];
        }

        // Images (seulement à la création)
        $extensions = [];
        if ($sportModifie === null) {
            foreach (['image1', 'image2'] as $nomChamp) {
                $extension = verifierImage($_FILES[$nomChamp] ?? null);
                if ($extension === false) {
                    $erreurs[] = $t['erreur_image'];
                } elseif ($extension !== null) {
                    $extensions[$nomChamp] = $extension;
                }
            }
        }

        if (count($erreurs) === 0) {
            try {
                // Les textes vides deviennent NULL dans la base
                $sport = new Sport(
                    $sportModifie?->getId(),
                    $valeurs['nom'],
                    $valeurs['accroche'] ?: null,
                    $valeurs['origine'] ?: null,
                    $valeurs['joueurs'] ?: null,
                    $valeurs['terrain'] ?: null,
                    $valeurs['contact'] ?: null,
                    $valeurs['description'],
                    // Les retours à la ligne Windows (\r\n) deviennent \n pour enListe()
                    str_replace("\r\n", "\n", $valeurs['regles']),
                    str_replace("\r\n", "\n", $valeurs['materiel']) ?: null,
                    str_replace("\r\n", "\n", $valeurs['qualites']) ?: null,
                    $valeurs['id_categorie']
                );

                if ($sportModifie !== null) {
                    $sportsManager->updateSport($sport);
                    $idSport = $sportModifie->getId();
                } else {
                    // L'utilisateur connecté devient l'auteur du sport
                    $idSport = $sportsManager->addSport($sport, $utilisateurId);
                }

                // Enregistrement des images dans public/img/uploads/
                foreach ($extensions as $nomChamp => $extension) {
                    $dossier = __DIR__ . '/img/uploads/';
                    if (!is_dir($dossier)) {
                        mkdir($dossier, 0755, true);
                    }

                    // Nom de fichier aléatoire : l'utilisateur ne choisit ni le nom
                    // ni l'extension (impossible d'envoyer un fichier .php par exemple)
                    $nomFichier = bin2hex(random_bytes(16)) . '.' . $extension;

                    if (move_uploaded_file($_FILES[$nomChamp]['tmp_name'], $dossier . $nomFichier)) {
                        $sportsManager->addImage('img/uploads/' . $nomFichier, $valeurs['nom'], $idSport);
                    }
                }

                // Succès : on affiche la page du sport
                header('Location: sport.php?id=' . $idSport);
                exit();
            } catch (PDOException $e) {
                // Erreur de base de données : on n'affiche pas le détail technique
                $erreurs[] = $t['erreur_serveur'];
            }
        }
    }
}

// ---------- 4. Affichage ----------

// Titre de la page selon le cas
if ($sportModifie !== null) {
    $titre = $t['modifier_titre'];
} elseif ($estAdmin) {
    $titre = $t['creer_titre_admin'];
} else {
    $titre = $t['creer_titre'];
}

// Adresse du formulaire (on garde ?id=... en modification)
$actionFormulaire = 'creer-sport.php' . ($sportModifie !== null ? '?id=' . $sportModifie->getId() : '');

// Images existantes (affichées en modification)
$imagesExistantes = $sportModifie !== null ? $sportsManager->getImagesDuSport($sportModifie->getId()) : [];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre) ?> | <?= htmlspecialchars($t['accueil_titre']) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="<?= $estAdmin ? 'theme-sombre' : 'theme-jaune' ?>">
    <!-- Maquette : page jaune pour les utilisateurs, bleu foncé pour les admins -->
    <?php require __DIR__ . '/../src/partials/nav.php'; ?>

    <main class="contenu page-sport form-sport">
        <h1><?= htmlspecialchars($titre) ?></h1>
        <p><?= htmlspecialchars($sportModifie !== null ? $t['modifier_intro'] : $t['creer_intro']) ?></p>

        <!-- Erreurs (htmlspecialchars par sécurité) -->
        <?php foreach ($erreurs as $erreur) { ?>
            <p class="message-erreur boite-message"><?= htmlspecialchars($erreur) ?></p>
        <?php } ?>

        <?php if ($demandeSuppression) { ?>
            <!-- Confirmation de suppression (2e étape) -->
            <form class="boite-message confirmation" method="post" action="<?= htmlspecialchars($actionFormulaire) ?>">
                <p><?= htmlspecialchars($t['creer_confirmer_suppression']) ?></p>
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                <button class="bouton bouton-supprimer" type="submit" name="action" value="confirmer-suppression"><?= htmlspecialchars($t['creer_oui_supprimer']) ?></button>
                <a class="bouton bouton-contour" href="<?= htmlspecialchars($actionFormulaire) ?>"><?= htmlspecialchars($t['annuler']) ?></a>
            </form>
        <?php } ?>

        <!-- enctype="multipart/form-data" est obligatoire pour envoyer des fichiers -->
        <form method="post" action="<?= htmlspecialchars($actionFormulaire) ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

            <!-- Haut : même mise en page que la page d'un sport -->
            <section class="sport-entete">
                <div>
                    <label for="nom"><?= htmlspecialchars($t['creer_nom']) ?></label>
                    <input class="champ-titre" type="text" id="nom" name="nom" maxlength="100" required
                        value="<?= htmlspecialchars($valeurs['nom']) ?>">

                    <label for="accroche"><?= htmlspecialchars($t['creer_accroche']) ?></label>
                    <input class="accroche" type="text" id="accroche" name="accroche" maxlength="255"
                        value="<?= htmlspecialchars($valeurs['accroche']) ?>">

                    <!-- Origine, joueurs, terrain, contact : « Libellé : ______ » -->
                    <div class="infos-form">
                        <?php foreach ($champsCourts as $champ => $libelle) { ?>
                            <label for="<?= $champ ?>"><?= htmlspecialchars($libelle) ?></label>
                            <input type="text" id="<?= $champ ?>" name="<?= $champ ?>" maxlength="255"
                                value="<?= htmlspecialchars($valeurs[$champ]) ?>">
                        <?php } ?>
                    </div>

                    <label for="description"><?= htmlspecialchars($t['sport_description']) ?></label>
                    <textarea id="description" name="description" required><?= htmlspecialchars($valeurs['description']) ?></textarea>
                </div>

                <?php if ($sportModifie !== null) { ?>
                    <!-- En modification : on montre l'image actuelle -->
                    <?php if (isset($imagesExistantes[0])) { ?>
                        <img src="<?= htmlspecialchars($imagesExistantes[0]['url']) ?>" alt="">
                    <?php } ?>
                <?php } else { ?>
                    <!-- Zone d'image (appareil photo de la maquette) : cliquer ouvre le choix de fichier -->
                    <label class="zone-image">
                        <span class="icone-photo" aria-hidden="true">📷</span>
                        <span><?= htmlspecialchars($t['creer_image']) ?></span>
                        <input type="file" name="image1" accept="image/jpeg,image/png,image/webp">
                    </label>
                <?php } ?>
            </section>

            <label for="regles"><?= htmlspecialchars($t['sport_regles']) ?> <small>(<?= htmlspecialchars($t['creer_aide_liste']) ?>)</small></label>
            <textarea id="regles" name="regles" required><?= htmlspecialchars($valeurs['regles']) ?></textarea>

            <!-- Bas : image à gauche, matériel + qualités à droite -->
            <section class="sport-bas">
                <?php if ($sportModifie !== null) { ?>
                    <?php if (isset($imagesExistantes[1])) { ?>
                        <img src="<?= htmlspecialchars($imagesExistantes[1]['url']) ?>" alt="">
                    <?php } ?>
                <?php } else { ?>
                    <label class="zone-image">
                        <span class="icone-photo" aria-hidden="true">📷</span>
                        <span><?= htmlspecialchars($t['creer_image']) ?></span>
                        <input type="file" name="image2" accept="image/jpeg,image/png,image/webp">
                    </label>
                <?php } ?>

                <div>
                    <label for="materiel"><?= htmlspecialchars($t['sport_materiel']) ?> <small>(<?= htmlspecialchars($t['creer_aide_liste']) ?>)</small></label>
                    <textarea id="materiel" name="materiel"><?= htmlspecialchars($valeurs['materiel']) ?></textarea>

                    <label for="qualites"><?= htmlspecialchars($t['sport_qualites']) ?> <small>(<?= htmlspecialchars($t['creer_aide_liste']) ?>)</small></label>
                    <textarea id="qualites" name="qualites"><?= htmlspecialchars($valeurs['qualites']) ?></textarea>
                </div>
            </section>

            <label for="id_categorie"><?= htmlspecialchars($t['creer_categorie']) ?></label>
            <select id="id_categorie" name="id_categorie" required>
                <option value=""><?= htmlspecialchars($t['creer_choisir']) ?></option>
                <?php foreach ($categories as $categorie) { ?>
                    <option value="<?= htmlspecialchars($categorie->getId()) ?>"
                        <?= $categorie->getId() === $valeurs['id_categorie'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($categorie->getNom()) ?>
                    </option>
                <?php } ?>
            </select>

            <!-- Boutons : Valider (vert) ; admin en modification : Modifier (bleu) + Supprimer (rouge) -->
            <div class="actions-formulaire">
                <?php if ($sportModifie !== null) { ?>
                    <button class="bouton bouton-modifier" type="submit" name="action" value="enregistrer"><?= htmlspecialchars($t['creer_modifier']) ?></button>
                    <!-- formnovalidate : pas besoin que les champs soient remplis pour supprimer -->
                    <button class="bouton bouton-supprimer" type="submit" name="action" value="supprimer" formnovalidate><?= htmlspecialchars($t['creer_supprimer']) ?></button>
                <?php } else { ?>
                    <button class="bouton bouton-valider" type="submit" name="action" value="enregistrer"><?= htmlspecialchars($t['creer_valider']) ?></button>
                    <!-- Utilisateur : « Supprimer » de la maquette = abandonner la création -->
                    <a class="bouton bouton-supprimer" href="index.php"><?= htmlspecialchars($t['annuler']) ?></a>
                <?php } ?>
            </div>
        </form>
    </main>

    <footer class="pied">
        <p><?= htmlspecialchars($t['pied']) ?></p>
    </footer>
</body>

</html>
