<?php


class SportsManager {
    private $database;
    private string $langue;

    // On donne la langue choisie au manager (par défaut : français)
    public function __construct(string $langue = 'fr') {
        $this->database = new Database();
        $this->langue = $langue;
    }

    // Renvoie le texte d'un champ dans la langue choisie.
    // Si la traduction anglaise n'existe pas, on garde le français.
    private function traduire(array $data, string $champ): ?string {
        if ($this->langue === 'en' && !empty($data[$champ . '_en'])) {
            return $data[$champ . '_en'];
        }
        return $data[$champ];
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

    public function addSport(Sport $sport): int {
        // Définition de la requête SQL pour ajouter un sport
        $sql = "INSERT INTO sport (nom, accroche, origine, joueurs, terrain, contact, description, regles, materiel, qualites, id_categorie)
                VALUES (:nom, :accroche, :origine, :joueurs, :terrain, :contact, :description, :regles, :materiel, :qualites, :id_categorie)";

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

    // Transforme un tableau associatif (une ligne de la base) en objet Sport, dans la langue choisie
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
