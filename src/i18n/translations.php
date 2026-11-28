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

        // Page d'un sport
        'sport_categorie' => 'Catégorie',
        'sport_origine' => 'Origine',
        'sport_joueurs' => 'Joueurs',
        'sport_terrain' => 'Terrain',
        'sport_contact' => 'Contact',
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
        'sport_categorie' => 'Category',
        'sport_origine' => 'Origin',
        'sport_joueurs' => 'Players',
        'sport_terrain' => 'Field',
        'sport_contact' => 'Contact',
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
    ],
];
