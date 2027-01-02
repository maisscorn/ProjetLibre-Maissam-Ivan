<?php
// Fichier de traduction (méthode du cours 07).
// Un tableau associatif par langue : la clé est la même partout,
// seule la valeur (le texte affiché) change.
// Pour ajouter une langue (ex. 'de'), il suffit d'ajouter un tableau ici.

$translations = [
    'fr' => [
        // Navigation
        'nav_accueil' => 'Accueil',
        'nav_sports' => 'Les sports niches',
        'nav_inscription' => "S'inscrire/se connecter",
        'nav_langue' => 'Langue',

        // Pied de page
        'pied' => 'Projet réalisé dans le cadre du cours ProgServ2 – HEIG-VD.',

        // Accueil
        'accueil_titre' => 'Sports niches',
        'accueil_intro' => 'Un site pour partir à la rencontre de sports méconnus, insolites et très niches, parce que le sport ne se limite pas au football et au basket !',
        'accueil_bouton' => 'Découvrir',
        'accueil_categories' => 'Nos catégories',

        // Page d'un sport (le « : » est dans le texte, car l'anglais n'a pas d'espace avant)
        'sport_categorie' => 'Catégorie :',
        'sport_origine' => 'Origine :',
        'sport_joueurs' => 'Joueurs :',
        'sport_terrain' => 'Terrain :',
        'sport_contact' => 'Contact :',
        'sport_description' => 'En quoi ça consiste',
        'sport_regles' => 'Les règles de base',
        'sport_materiel' => 'Matériel',
        'sport_qualites' => 'Les qualités nécessaires',
        'sport_meme_categorie' => 'Dans la même catégorie',
        'sport_id_invalide' => 'Identifiant invalide.',
        'sport_introuvable' => 'Sport introuvable.',

        // Inscription
        'inscription_titre' => 'Inscription',
        'inscription_intro' => "Inscris-toi pour accéder à plus d'avantages :",
        'inscription_avantage_favoris' => 'ta liste de sports favoris',
        'inscription_avantage_ajout' => "l'ajout de tes propres sports niches",
        'inscription_prenom' => 'Prénom',
        'inscription_nom' => 'Nom',
        'inscription_date' => 'Date de naissance',
        'inscription_email' => 'Adresse e-mail',
        'inscription_mdp' => 'Mot de passe (8 caractères minimum)',
        'inscription_bouton' => "S'inscrire",
        'inscription_deja' => 'Déjà inscrit·e ?',
        'inscription_connexion' => 'Se connecter',
        'inscription_succes' => 'Ton compte a bien été créé, tu peux maintenant te connecter.',

        // Erreurs du formulaire d'inscription
        'erreur_prenom' => 'Le prénom est obligatoire (50 caractères maximum).',
        'erreur_nom' => 'Le nom est obligatoire (50 caractères maximum).',
        'erreur_date' => "La date de naissance n'est pas valide.",
        'erreur_date_futur' => 'La date de naissance ne peut pas être dans le futur.',
        'erreur_email' => "L'adresse e-mail n'est pas valide.",
        'erreur_mdp' => 'Le mot de passe doit contenir au moins 8 caractères.',
        'erreur_email_pris' => 'Un compte existe déjà avec cette adresse e-mail.',
        'erreur_serveur' => 'Une erreur est survenue, réessaie plus tard.',

        // Navigation (utilisateur connecté)
        'nav_favoris' => 'Mes favoris',
        'nav_ajouter' => 'Ajouter un sport',
        'nav_deconnexion' => 'Se déconnecter',

        'nav_profil' => 'Mon profil',
        'profil_titre' => 'Mon profil',
        'profil_bouton' => 'Enregistrer',
        'profil_succes' => 'Ton profil a bien été modifié.',

        // Accueil (utilisateur connecté)
        'bienvenue_titre' => 'Bienvenue',
        'bienvenue_texte' => "Ici, tu as accès à toutes nos offres exclusives. Tu peux ajouter des sports à tes favoris pour les retrouver plus facilement, et partager les sports niches que tu veux faire connaître au monde.",

        // Connexion
        'connexion_titre' => 'Connexion',
        'connexion_intro' => 'Content·e de te revoir ! Connecte-toi pour retrouver tes favoris et ajouter des sports.',
        'connexion_bouton' => 'Se connecter',
        'connexion_pas_compte' => 'Pas encore de compte ?',
        'connexion_inscrire' => "S'inscrire",
        'connexion_erreur' => 'E-mail ou mot de passe incorrect.',

        // Déconnexion
        'deconnexion_titre' => 'Se déconnecter',
        'deconnexion_texte' => "Merci d'avoir visité notre site, à la prochaine !",
        'deconnexion_question' => 'Es-tu sûr·e de vouloir te déconnecter ?',
        'deconnexion_bouton' => 'Se déconnecter',
        'annuler' => 'Annuler',

        // Favoris
        'favoris_titre' => 'Liste des favoris',
        'favoris_vide' => "Tu n'as encore aucun sport en favori.",
        'favoris_decouvrir' => 'Découvrir les sports',
        'favoris_voir' => 'Voir la fiche',
        'favoris_ajouter' => '☆ Ajouter aux favoris',
        'favoris_retirer' => '★ Retirer des favoris',
        'favoris_retirer_court' => 'Retirer',

        // Création / modification d'un sport
        'creer_titre' => 'Ajout de sport',
        'creer_titre_admin' => 'Ajout de sport admin',
        'modifier_titre' => 'Modifier un sport',
        'creer_intro' => 'Ajoute toutes les informations que tu veux sur le sport niche que tu veux partager sur notre site.',
        'modifier_intro' => 'Modifie les informations de ce sport. Seuls les administrateurs peuvent le faire.',
        'creer_nom' => 'Titre',
        'creer_accroche' => "Phrase d'accroche",
        'creer_image' => 'Ajouter une image (JPG, PNG ou WebP, 2 Mo max.)',
        'creer_aide_liste' => 'Un élément par ligne',
        'creer_categorie' => 'Catégorie',
        'creer_choisir' => '— Choisir —',
        'creer_valider' => 'Valider',
        'creer_modifier' => 'Modifier',
        'creer_supprimer' => 'Supprimer',
        'creer_succes' => 'Le sport a bien été enregistré.',
        'creer_supprime' => 'Le sport a bien été supprimé.',
        'creer_confirmer_suppression' => 'Supprimer définitivement ce sport ? Cette action est irréversible.',
        'creer_oui_supprimer' => 'Oui, supprimer',
        'sport_modifier_lien' => 'Modifier ce sport',
        'sport_auteur' => 'Par',
        'sport_auteur_equipe' => "l'équipe Sports niches",

        // Erreurs du formulaire de sport
        'erreur_sport_nom' => 'Le titre est obligatoire (100 caractères maximum).',
        'erreur_sport_nom_pris' => 'Un sport porte déjà ce nom.',
        'erreur_sport_court' => 'Les champs accroche, origine, joueurs, terrain et contact font 255 caractères maximum.',
        'erreur_sport_description' => 'La description est obligatoire.',
        'erreur_sport_regles' => 'Les règles sont obligatoires.',
        'erreur_sport_categorie' => 'Choisis une catégorie valide.',
        'erreur_image' => "L'image doit être un fichier JPG, PNG ou WebP de 2 Mo maximum.",
        'erreur_csrf' => 'Le formulaire a expiré, réessaie.',
        'erreur_acces' => "Tu n'as pas accès à cette page.",

        // Administration
        'nav_admin' => 'Admin',
        'admin_titre' => 'Administration',
        'admin_intro' => 'Gère les sports et les rôles des utilisateurs.',
        'admin_sports' => 'Sports',
        'admin_utilisateurs' => 'Utilisateurs',
        'admin_nom' => 'Nom',
        'admin_actions' => 'Actions',
        'admin_voir' => 'Voir',
        'admin_modifier' => 'Modifier / Supprimer',
        'admin_role' => 'Rôle',
        'admin_role_utilisateur' => 'Utilisateur',
        'admin_role_admin' => 'Administrateur',
        'admin_changer' => 'Changer',
        'admin_vous' => 'toi',
        'admin_succes' => 'Le rôle a bien été modifié.',
        'admin_erreur_soi' => 'Tu ne peux pas changer ton propre rôle.',
        'admin_erreur_role' => 'Rôle invalide.',

        // Page « Accès refusé » (401 / 403)
        'acces_titre_connexion' => 'Page réservée aux membres',
        'acces_texte_connexion' => "Pour voir cette page, il faut être connecté·e. Connecte-toi ou crée un compte en quelques secondes !",
        'acces_titre_admin' => 'Accès interdit',
        'acces_texte_admin' => "Cette page est réservée aux administrateur·rices. Tu peux continuer à découvrir les sports niches depuis l'accueil.",
        'acces_accueil' => "Retour à l'accueil",
        'acces_legende_connexion' => "Toi, qui essaies d'entrer sans être connecté·e 😭",
        'acces_legende_admin' => "Toi, en train de te glisser dans la page admin 👀",

        // Page d'un sport (visiteur)
        'sport_connecte_favoris' => 'Se connecter pour ajouter aux favoris',

        // E-mail de bienvenue (%s est remplacé par le prénom / l'e-mail)
        'mail_bienvenue_sujet' => 'Bienvenue sur Sports niches !',
        'mail_bienvenue_titre' => 'Bienvenue, %s !',
        'mail_bienvenue_compte' => "Ton compte Sports niches a bien été créé avec l'adresse %s.",
        'mail_bienvenue_suite' => 'Tu peux maintenant te connecter et ajouter tes sports préférés à tes favoris.',

    ],

    'en' => [
        // Navigation
        'nav_accueil' => 'Home',
        'nav_sports' => 'Niche sports',
        'nav_inscription' => 'Sign up/log in',
        'nav_langue' => 'Language',

        // Pied de page
        'pied' => 'Project made for the ProgServ2 course – HEIG-VD.',

        // Accueil
        'accueil_titre' => 'Niche sports',
        'accueil_intro' => "A website to discover little-known, unusual and very niche sports, because sport isn't just football and basketball!",
        'accueil_bouton' => 'Discover',
        'accueil_categories' => 'Our categories',

        // Page d'un sport
        'sport_categorie' => 'Category:',
        'sport_origine' => 'Origin:',
        'sport_joueurs' => 'Players:',
        'sport_terrain' => 'Field:',
        'sport_contact' => 'Contact:',
        'sport_description' => 'What is it about',
        'sport_regles' => 'Basic rules',
        'sport_materiel' => 'Equipment',
        'sport_qualites' => 'Required skills',
        'sport_meme_categorie' => 'In the same category',
        'sport_id_invalide' => 'Invalid identifier.',
        'sport_introuvable' => 'Sport not found.',

        // Inscription
        'inscription_titre' => 'Sign up',
        'inscription_intro' => 'Sign up to get more benefits:',
        'inscription_avantage_favoris' => 'your list of favourite sports',
        'inscription_avantage_ajout' => 'adding your own niche sports',
        'inscription_prenom' => 'First name',
        'inscription_nom' => 'Last name',
        'inscription_date' => 'Date of birth',
        'inscription_email' => 'Email address',
        'inscription_mdp' => 'Password (at least 8 characters)',
        'inscription_bouton' => 'Sign up',
        'inscription_deja' => 'Already have an account?',
        'inscription_connexion' => 'Log in',
        'inscription_succes' => 'Your account has been created, you can now log in.',

        // Erreurs du formulaire d'inscription
        'erreur_prenom' => 'First name is required (50 characters maximum).',
        'erreur_nom' => 'Last name is required (50 characters maximum).',
        'erreur_date' => 'The date of birth is not valid.',
        'erreur_date_futur' => 'The date of birth cannot be in the future.',
        'erreur_email' => 'The email address is not valid.',
        'erreur_mdp' => 'The password must be at least 8 characters long.',
        'erreur_email_pris' => 'An account already exists with this email address.',
        'erreur_serveur' => 'Something went wrong, please try again later.',

        // Navigation (logged-in user)
        'nav_favoris' => 'My favourites',
        'nav_ajouter' => 'Add a sport',
        'nav_deconnexion' => 'Log out',

        // Home (logged-in user)
        'bienvenue_titre' => 'Welcome',
        'bienvenue_texte' => 'Here you have access to all our exclusive features. You can add sports to your favourites to find them more easily, and share the niche sports you want the world to know about.',

        // Login
        'connexion_titre' => 'Log in',
        'connexion_intro' => 'Good to see you again! Log in to find your favourites and add sports.',
        'connexion_bouton' => 'Log in',
        'connexion_pas_compte' => "Don't have an account yet?",
        'connexion_inscrire' => 'Sign up',
        'connexion_erreur' => 'Incorrect email or password.',

        // Logout
        'deconnexion_titre' => 'Log out',
        'deconnexion_texte' => 'Thanks for visiting our website, see you soon!',
        'deconnexion_question' => 'Are you sure you want to log out?',
        'deconnexion_bouton' => 'Log out',
        'annuler' => 'Cancel',

        'nav_profil' => 'My profile',
        'profil_titre' => 'My profile',
        'profil_bouton' => 'Save',
        'profil_succes' => 'Your profile has been updated.',

        // Favourites
        'favoris_titre' => 'Favourites list',
        'favoris_vide' => "You don't have any favourite sports yet.",
        'favoris_decouvrir' => 'Discover the sports',
        'favoris_voir' => 'See the page',
        'favoris_ajouter' => '☆ Add to favourites',
        'favoris_retirer' => '★ Remove from favourites',
        'favoris_retirer_court' => 'Remove',

        // Create / edit a sport
        'creer_titre' => 'Add a sport',
        'creer_titre_admin' => 'Add a sport (admin)',
        'modifier_titre' => 'Edit a sport',
        'modifier_intro' => 'Edit the information of this sport. Only administrators can do this.',
        'creer_intro' => 'Add all the information you want about the niche sport you want to share on our website.',
        'creer_nom' => 'Title',
        'creer_accroche' => 'Tagline',
        'creer_image' => 'Add an image (JPG, PNG or WebP, 2 MB max.)',
        'creer_aide_liste' => 'One item per line',
        'creer_categorie' => 'Category',
        'creer_choisir' => '— Choose —',
        'creer_valider' => 'Save',
        'creer_modifier' => 'Edit',
        'creer_supprimer' => 'Delete',
        'creer_succes' => 'The sport has been saved.',
        'creer_supprime' => 'The sport has been deleted.',
        'creer_confirmer_suppression' => 'Permanently delete this sport? This cannot be undone.',
        'creer_oui_supprimer' => 'Yes, delete',
        'sport_modifier_lien' => 'Edit this sport',
        'sport_auteur' => 'By',
        'sport_auteur_equipe' => 'the Niche sports team',

        // Sport form errors
        'erreur_sport_nom' => 'The title is required (100 characters maximum).',
        'erreur_sport_nom_pris' => 'A sport with this name already exists.',
        'erreur_sport_court' => 'The tagline, origin, players, field and contact fields are 255 characters maximum.',
        'erreur_sport_description' => 'The description is required.',
        'erreur_sport_regles' => 'The rules are required.',
        'erreur_sport_categorie' => 'Choose a valid category.',
        'erreur_image' => 'The image must be a JPG, PNG or WebP file of 2 MB maximum.',
        'erreur_csrf' => 'The form has expired, please try again.',
        'erreur_acces' => "You don't have access to this page.",

        // Administration
        'nav_admin' => 'Admin',
        'admin_titre' => 'Administration',
        'admin_intro' => 'Manage sports and user roles.',
        'admin_sports' => 'Sports',
        'admin_utilisateurs' => 'Users',
        'admin_nom' => 'Name',
        'admin_actions' => 'Actions',
        'admin_voir' => 'View',
        'admin_modifier' => 'Edit / Delete',
        'admin_role' => 'Role',
        'admin_role_utilisateur' => 'User',
        'admin_role_admin' => 'Administrator',
        'admin_changer' => 'Change',
        'admin_vous' => 'you',
        'admin_succes' => 'The role has been updated.',
        'admin_erreur_soi' => "You can't change your own role.",
        'admin_erreur_role' => 'Invalid role.',

        // "Access denied" page (401 / 403)
        'acces_titre_connexion' => 'Members only',
        'acces_texte_connexion' => 'You need to be logged in to see this page. Log in or create an account in a few seconds!',
        'acces_titre_admin' => 'Access forbidden',
        'acces_texte_admin' => 'This page is for administrators only. You can keep discovering niche sports from the home page.',
        'acces_accueil' => 'Back to home',
        'acces_legende_connexion' => 'You, trying to get in without logging in 😭',
        'acces_legende_admin' => 'You, sneaking into the admin page 👀',

        // Sport page (visitor)
        'sport_connecte_favoris' => 'Log in to add to favourites',

        // Welcome e-mail
        'mail_bienvenue_sujet' => 'Welcome to Niche sports!',
        'mail_bienvenue_titre' => 'Welcome, %s!',
        'mail_bienvenue_compte' => 'Your Niche sports account has been created with the address %s.',
        'mail_bienvenue_suite' => 'You can now log in and add your favourite sports to your favourites.',

    ],
];
