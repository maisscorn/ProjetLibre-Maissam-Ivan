-- Migration : ajoute l'auteur d'un sport SANS effacer la base.
-- À exécuter UNE SEULE FOIS dans phpMyAdmin (onglet SQL), en local et sur Infomaniak.

USE my_database;

-- id de l'utilisateur qui a créé le sport.
-- NULL pour les sports déjà existants (affichés « Par l'équipe Sports niches »).
-- ON DELETE SET NULL : si le compte est supprimé, le sport reste, sans auteur.
ALTER TABLE sport
    ADD COLUMN id_auteur INT NULL,
    ADD FOREIGN KEY (id_auteur) REFERENCES utilisateur(id_utilisateur) ON DELETE SET NULL;
