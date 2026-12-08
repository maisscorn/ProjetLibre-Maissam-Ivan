<?php

class SportsManager {
    private $database;
    private string $langue; // langue d'affichage ('fr' ou 'en')

    // La langue est donnée par la page (variable $language de langue.php).
    // 'fr' par défaut, pour que new SportsManager() fonctionne toujours.
    public function __construct(string $langue = 'fr') {
        $this->database = new Database();
        $this->langue = $langue;
    }

    public function getSports(): array {
        // Définition de la requête SQL pour récupérer tous les sports
        $sql = "SELECT * FROM sport ORDER BY nom";

        // Préparation et exécution de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->execute();

        // Récupération de tous les sports
        $sports = $stmt->fetchAll();

        // Transformation des tableaux associatifs en objets Sport
        $sports = array_map(function ($sportData) {
            return $this->creerSport($sportData);
        }, $sports);

        return $sports;
    }

    public function getSportsParCategorie(int $idCategorie): array {
        // Définition de la requête SQL pour récupérer les sports d'une catégorie
        $sql = "SELECT * FROM sport WHERE id_categorie = :id_categorie ORDER BY nom";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec le paramètre
        $stmt->bindValue(':id_categorie', $idCategorie);

        // Exécution de la requête SQL
        $stmt->execute();

        // Récupération des sports
        $sports = $stmt->fetchAll();

        // Transformation des tableaux associatifs en objets Sport
        $sports = array_map(function ($sportData) {
            return $this->creerSport($sportData);
        }, $sports);

        return $sports;
    }

    public function getSport(int $id): ?Sport {
        // Définition de la requête SQL pour récupérer un sport
        $sql = "SELECT * FROM sport WHERE id_sport = :id";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec le paramètre
        $stmt->bindValue(':id', $id);

        // Exécution de la requête SQL
        $stmt->execute();

        // Récupération du sport
        $sportData = $stmt->fetch();

        // Si le sport n'existe pas, on retourne null
        if (!$sportData) {
            return null;
        }

        return $this->creerSport($sportData);
    }

    // $idAuteur : id de l'utilisateur qui crée le sport (null = pas d'auteur connu)
    public function addSport(Sport $sport, ?int $idAuteur = null): int {
        // Définition de la requête SQL pour ajouter un sport
        $sql = "INSERT INTO sport (nom, accroche, origine, joueurs, terrain, contact, description, regles, materiel, qualites, id_categorie, id_auteur)
                VALUES (:nom, :accroche, :origine, :joueurs, :terrain, :contact, :description, :regles, :materiel, :qualites, :id_categorie, :id_auteur)";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec les paramètres
        $stmt->bindValue(':nom', $sport->getNom());
        $stmt->bindValue(':accroche', $sport->getAccroche());
        $stmt->bindValue(':origine', $sport->getOrigine());
        $stmt->bindValue(':joueurs', $sport->getJoueurs());
        $stmt->bindValue(':terrain', $sport->getTerrain());
        $stmt->bindValue(':contact', $sport->getContact());
        $stmt->bindValue(':description', $sport->getDescription());
        $stmt->bindValue(':regles', $sport->getRegles());
        $stmt->bindValue(':materiel', $sport->getMateriel());
        $stmt->bindValue(':qualites', $sport->getQualites());
        $stmt->bindValue(':id_categorie', $sport->getIdCategorie());
        $stmt->bindValue(':id_auteur', $idAuteur);

        // Exécution de la requête SQL pour ajouter un sport
        $stmt->execute();

        // Retour de l'identifiant du sport ajouté
        return $this->database->getPdo()->lastInsertId();
    }

    public function removeSport(int $id): bool {
        // Définition de la requête SQL pour supprimer un sport
        $sql = "DELETE FROM sport WHERE id_sport = :id";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec le paramètre
        $stmt->bindValue(':id', $id);

        // Exécution de la requête SQL pour supprimer un sport
        return $stmt->execute();
    }

    public function updateSport(Sport $sport): bool {
        // Définition de la requête SQL pour modifier un sport (textes en français)
        $sql = "UPDATE sport SET nom = :nom, accroche = :accroche, origine = :origine, joueurs = :joueurs,
                terrain = :terrain, contact = :contact, description = :description, regles = :regles,
                materiel = :materiel, qualites = :qualites, id_categorie = :id_categorie
                WHERE id_sport = :id";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec les paramètres
        $stmt->bindValue(':nom', $sport->getNom());
        $stmt->bindValue(':accroche', $sport->getAccroche());
        $stmt->bindValue(':origine', $sport->getOrigine());
        $stmt->bindValue(':joueurs', $sport->getJoueurs());
        $stmt->bindValue(':terrain', $sport->getTerrain());
        $stmt->bindValue(':contact', $sport->getContact());
        $stmt->bindValue(':description', $sport->getDescription());
        $stmt->bindValue(':regles', $sport->getRegles());
        $stmt->bindValue(':materiel', $sport->getMateriel());
        $stmt->bindValue(':qualites', $sport->getQualites());
        $stmt->bindValue(':id_categorie', $sport->getIdCategorie());
        $stmt->bindValue(':id', $sport->getId());

        // Exécution de la requête SQL pour modifier le sport
        return $stmt->execute();
    }

    // Vérifie si un autre sport porte déjà ce nom (la colonne nom est UNIQUE).
    // $idAExclure : en modification, le sport lui-même ne compte pas.
    public function nomExiste(string $nom, ?int $idAExclure = null): bool {
        // Définition de la requête SQL
        $sql = "SELECT COUNT(*) FROM sport WHERE nom = :nom AND id_sport != :id";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec les paramètres (0 = aucun sport à exclure)
        $stmt->bindValue(':nom', $nom);
        $stmt->bindValue(':id', $idAExclure ?? 0);

        // Exécution de la requête SQL
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    // Sports mis en favoris par un utilisateur, classés par catégorie puis par nom
    public function getSportsFavoris(int $idUtilisateur): array {
        // Définition de la requête SQL : jointure entre sport et suivre
        $sql = "SELECT sport.* FROM sport
                JOIN suivre ON suivre.id_sport = sport.id_sport
                WHERE suivre.id_utilisateur = :id_utilisateur
                ORDER BY sport.id_categorie, sport.nom";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec le paramètre
        $stmt->bindValue(':id_utilisateur', $idUtilisateur);

        // Exécution de la requête SQL
        $stmt->execute();

        // Transformation des tableaux associatifs en objets Sport
        return array_map(function ($sportData) {
            return $this->creerSport($sportData);
        }, $stmt->fetchAll());
    }

    // Prénom et nom de l'auteur d'un sport (null si le sport n'a pas d'auteur)
    public function getNomAuteur(int $idSport): ?string {
        // Définition de la requête SQL : jointure entre sport et utilisateur
        $sql = "SELECT utilisateur.prenom, utilisateur.nom FROM sport
                JOIN utilisateur ON utilisateur.id_utilisateur = sport.id_auteur
                WHERE sport.id_sport = :id_sport";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec le paramètre
        $stmt->bindValue(':id_sport', $idSport);

        // Exécution de la requête SQL
        $stmt->execute();

        $auteur = $stmt->fetch();

        // Pas d'auteur (sport d'origine, ou compte supprimé)
        if (!$auteur) {
            return null;
        }

        return $auteur['prenom'] . ' ' . $auteur['nom'];
    }

    public function addImage(string $url, ?string $legende, int $idSport): void {
        // Définition de la requête SQL pour ajouter une image à un sport
        $sql = "INSERT INTO image (url, legende, id_sport) VALUES (:url, :legende, :id_sport)";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec les paramètres
        $stmt->bindValue(':url', $url);
        $stmt->bindValue(':legende', $legende);
        $stmt->bindValue(':id_sport', $idSport);

        // Exécution de la requête SQL
        $stmt->execute();
    }

    public function getImagesDuSport(int $idSport): array {
        // Définition de la requête SQL pour récupérer les images d'un sport
        $sql = "SELECT url, legende FROM image WHERE id_sport = :id_sport ORDER BY id_image";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec le paramètre
        $stmt->bindValue(':id_sport', $idSport);

        // Exécution de la requête SQL
        $stmt->execute();

        // Retourne un tableau de tableaux associatifs ['url' => ..., 'legende' => ...]
        return $stmt->fetchAll();
    }

    // Choisit la bonne colonne selon la langue.
    // Ex. : en anglais, pour le champ 'description', on prend 'description_en'.
    // Si la traduction est vide (NULL), on garde le français
    // (utile pour les sports ajoutés par les utilisateurs, pas encore traduits).
    private function traduire(array $data, string $champ): ?string {
        $colonneTraduite = $champ . '_' . $this->langue; // ex. 'description_en'

        if ($this->langue !== 'fr' && !empty($data[$colonneTraduite])) {
            return $data[$colonneTraduite];
        }

        return $data[$champ];
    }

    // Transforme un tableau associatif (une ligne de la base) en objet Sport,
    // avec les textes dans la langue choisie
    private function creerSport(array $sportData): Sport {
        return new Sport(
            $sportData['id_sport'],
            $this->traduire($sportData, 'nom'),
            $this->traduire($sportData, 'accroche'),
            $this->traduire($sportData, 'origine'),
            $this->traduire($sportData, 'joueurs'),
            $this->traduire($sportData, 'terrain'),
            $this->traduire($sportData, 'contact'),
            $this->traduire($sportData, 'description'),
            $this->traduire($sportData, 'regles'),
            $this->traduire($sportData, 'materiel'),
            $this->traduire($sportData, 'qualites'),
            $sportData['id_categorie']
        );
    }
}
