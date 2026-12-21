<?php

class UtilisateursManager {
    private $database;

    public function __construct() {
        $this->database = new Database();
    }

    public function addUtilisateur(Utilisateur $utilisateur): int {
        // Définition de la requête SQL pour ajouter un utilisateur
        $sql = "INSERT INTO utilisateur (nom, prenom, date_naissance, email, mot_de_passe, role)
                VALUES (:nom, :prenom, :date_naissance, :email, :mot_de_passe, :role)";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec les paramètres
        $stmt->bindValue(':nom', $utilisateur->getNom());
        $stmt->bindValue(':prenom', $utilisateur->getPrenom());
        $stmt->bindValue(':date_naissance', $utilisateur->getDateNaissance());
        $stmt->bindValue(':email', $utilisateur->getEmail());
        $stmt->bindValue(':mot_de_passe', $utilisateur->getMotDePasse());
        $stmt->bindValue(':role', $utilisateur->getRole());

        // Exécution de la requête SQL pour ajouter l'utilisateur
        $stmt->execute();

        // Récupération de l'identifiant de l'utilisateur ajouté
        return $this->database->getPdo()->lastInsertId();
    }

    public function getUtilisateurParEmail(string $email): ?Utilisateur {
        // Définition de la requête SQL pour récupérer un utilisateur par son e-mail
        $sql = "SELECT * FROM utilisateur WHERE email = :email";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec le paramètre
        $stmt->bindValue(':email', $email);

        // Exécution de la requête SQL
        $stmt->execute();

        // Récupération de l'utilisateur
        $utilisateurData = $stmt->fetch();

        // Si l'utilisateur n'existe pas, on retourne null
        if (!$utilisateurData) {
            return null;
        }

        return new Utilisateur(
            $utilisateurData['id_utilisateur'],
            $utilisateurData['nom'],
            $utilisateurData['prenom'],
            $utilisateurData['date_naissance'],
            $utilisateurData['email'],
            $utilisateurData['mot_de_passe'],
            $utilisateurData['role']
        );
    }

    public function verifierConnexion(string $email, string $motDePasse): ?Utilisateur {
        // On cherche l'utilisateur avec cet e-mail
        $utilisateur = $this->getUtilisateurParEmail($email);

        // On compare le mot de passe saisi avec le hash enregistré
        if ($utilisateur !== null && password_verify($motDePasse, $utilisateur->getMotDePasse())) {
            return $utilisateur;
        }

        return null;
    }

    // Tous les utilisateurs, pour la page admin (triés par nom)
    public function getUtilisateurs(): array {
        // Définition de la requête SQL pour récupérer tous les utilisateurs
        $sql = "SELECT * FROM utilisateur ORDER BY nom, prenom";

        // Préparation et exécution de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->execute();

        // Transformation des tableaux associatifs en objets Utilisateur
        return array_map(function ($utilisateurData) {
            return new Utilisateur(
                $utilisateurData['id_utilisateur'],
                $utilisateurData['nom'],
                $utilisateurData['prenom'],
                $utilisateurData['date_naissance'],
                $utilisateurData['email'],
                $utilisateurData['mot_de_passe'],
                $utilisateurData['role']
            );
        }, $stmt->fetchAll());
    }

    // Change le rôle d'un utilisateur ('utilisateur' ou 'admin')
    public function changerRole(int $id, string $role): bool {
        // On n'accepte que les deux rôles connus
        if ($role !== Utilisateur::ROLE_UTILISATEUR && $role !== Utilisateur::ROLE_ADMIN) {
            throw new InvalidArgumentException("Le rôle doit être 'utilisateur' ou 'admin'.");
        }

        // Définition de la requête SQL pour modifier le rôle
        $sql = "UPDATE utilisateur SET role = :role WHERE id_utilisateur = :id";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec les paramètres
        $stmt->bindValue(':role', $role);
        $stmt->bindValue(':id', $id);

        // Exécution de la requête SQL
        return $stmt->execute();
    }


    public function getUtilisateur(int $id): ?Utilisateur {
        // Définition de la requête SQL pour récupérer un utilisateur par son id.
        $sql = "SELECT * FROM utilisateur WHERE id_utilisateur = :id";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec le paramètre
        $stmt->bindValue(':id', $id);

        // Exécution de la requête SQL
        $stmt->execute();

        // Récupération de l'utilisateur
        $utilisateurData = $stmt->fetch();

        // Si l'utilisateur n'existe pas, on retourne null
        if (!$utilisateurData) {
            return null;
        }

        return new Utilisateur(
            $utilisateurData['id_utilisateur'],
            $utilisateurData['nom'],
            $utilisateurData['prenom'],
            $utilisateurData['date_naissance'],
            $utilisateurData['email'],
            $utilisateurData['mot_de_passe'],
            $utilisateurData['role']
        );
    }

    public function updateUtilisateur(Utilisateur $utilisateur): bool {

        // Définition de la requête SQL pour modifier le rôle
        $sql = "UPDATE utilisateur
SET nom = :nom, prenom = :prenom, date_naissance = :date_naissance, email = :email
WHERE id_utilisateur = :id";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec les paramètres
        $stmt->bindValue(':nom', $utilisateur->getNom());
        $stmt->bindValue(':prenom', $utilisateur->getPrenom());
        $stmt->bindValue(':date_naissance', $utilisateur->getDateNaissance());
        $stmt->bindValue(':email', $utilisateur->getEmail());
        $stmt->bindValue(':id', $utilisateur->getId());

        // Exécution de la requête SQL
        return $stmt->execute();
    }
}
