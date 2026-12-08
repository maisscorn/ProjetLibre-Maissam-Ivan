<?php

class CategoriesManager {
    private $database;
    private string $langue; // langue d'affichage ('fr' ou 'en')

    // La langue est donnée par la page (variable $language de langue.php).
    // 'fr' par défaut, pour que new CategoriesManager() fonctionne toujours.
    public function __construct(string $langue = 'fr') {
        $this->database = new Database();
        $this->langue = $langue;
    }

    public function getCategories(): array {
        // Définition de la requête SQL pour récupérer toutes les catégories
        $sql = "SELECT * FROM categorie ORDER BY id_categorie";

        // Préparation et exécution de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->execute();

        // Récupération de toutes les catégories
        $categories = $stmt->fetchAll();

        // Transformation des tableaux associatifs en objets Categorie
        $categories = array_map(function ($categorieData) {
            return $this->creerCategorie($categorieData);
        }, $categories);

        return $categories;
    }

    public function getCategorie(int $id): ?Categorie {
        // Définition de la requête SQL pour récupérer une catégorie
        $sql = "SELECT * FROM categorie WHERE id_categorie = :id";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec le paramètre
        $stmt->bindValue(':id', $id);

        // Exécution de la requête SQL
        $stmt->execute();

        // Récupération de la catégorie
        $categorieData = $stmt->fetch();

        // Si la catégorie n'existe pas, on retourne null
        if (!$categorieData) {
            return null;
        }

        return $this->creerCategorie($categorieData);
    }

    // Choisit la bonne colonne selon la langue.
    // Ex. : en anglais, pour le champ 'nom', on prend la colonne 'nom_en'.
    // Si la traduction est vide (NULL), on garde le français.
    private function traduire(array $data, string $champ): ?string {
        $colonneTraduite = $champ . '_' . $this->langue; // ex. 'nom_en'

        if ($this->langue !== 'fr' && !empty($data[$colonneTraduite])) {
            return $data[$colonneTraduite];
        }

        return $data[$champ];
    }

    // Transforme un tableau associatif (une ligne de la base) en objet Categorie
    private function creerCategorie(array $categorieData): Categorie {
        return new Categorie(
            $categorieData['id_categorie'],
            $this->traduire($categorieData, 'nom'),
            $this->traduire($categorieData, 'description'),
            $categorieData['image']
        );
    }
}
