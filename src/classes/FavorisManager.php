<?php

// Gère la table « suivre » : quels sports un utilisateur a mis en favoris.
class FavorisManager {
    private $database;

    public function __construct() {
        $this->database = new Database();
    }

    public function estFavori(int $idUtilisateur, int $idSport): bool {
        // Définition de la requête SQL pour savoir si le lien existe déjà
        $sql = "SELECT COUNT(*) FROM suivre WHERE id_utilisateur = :id_utilisateur AND id_sport = :id_sport";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec les paramètres
        $stmt->bindValue(':id_utilisateur', $idUtilisateur);
        $stmt->bindValue(':id_sport', $idSport);

        // Exécution de la requête SQL
        $stmt->execute();

        // fetchColumn() renvoie la première colonne : ici le nombre de lignes trouvées
        return $stmt->fetchColumn() > 0;
    }

    public function ajouterFavori(int $idUtilisateur, int $idSport): void {
        // Déjà en favori : rien à faire (évite une erreur de clé primaire en double)
        if ($this->estFavori($idUtilisateur, $idSport)) {
            return;
        }

        // Définition de la requête SQL pour ajouter un favori
        $sql = "INSERT INTO suivre (id_utilisateur, id_sport) VALUES (:id_utilisateur, :id_sport)";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec les paramètres
        $stmt->bindValue(':id_utilisateur', $idUtilisateur);
        $stmt->bindValue(':id_sport', $idSport);

        // Exécution de la requête SQL
        $stmt->execute();
    }

    public function retirerFavori(int $idUtilisateur, int $idSport): void {
        // Définition de la requête SQL pour retirer un favori
        $sql = "DELETE FROM suivre WHERE id_utilisateur = :id_utilisateur AND id_sport = :id_sport";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec les paramètres
        $stmt->bindValue(':id_utilisateur', $idUtilisateur);
        $stmt->bindValue(':id_sport', $idSport);

        // Exécution de la requête SQL
        $stmt->execute();
    }
}
