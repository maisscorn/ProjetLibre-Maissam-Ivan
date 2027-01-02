# Sports niches

Site web qui fait découvrir des sports méconnus et atypiques, parce que le sport
ne se limite pas au football et au basket.

Projet réalisé par Ivan et Maïssam dans le cadre du cours ProgServ2, à la
[HEIG-VD](https://heig-vd.ch).

Site en ligne : https://progserv2.nesammais.ch

## Fonctionnalités

Les sports sont classés par catégorie. Chaque page présente un sport, ses
règles, son matériel et des images.

|                                                 | Visiteur | Utilisateur connecté | Admin |
| ----------------------------------------------- | :------: | :------------------: | :---: |
| Consulter les sports, en français ou en anglais |    ✅    |          ✅          |  ✅   |
| Créer un compte                                 |    ✅    |                      |       |
| Ajouter des sports à ses favoris                |          |          ✅          |  ✅   |
| Ajouter une nouvelle page de sport              |          |          ✅          |  ✅   |
| Modifier son profil                             |          |          ✅          |  ✅   |
| Modifier ou supprimer un sport                  |          |                      |  ✅   |
| Changer le rôle d'un utilisateur                |          |                      |  ✅   |

## L'équipe

Nous avons fait la plus grande partie du projet à deux, souvent sur le même
ordinateur : le choix des fonctionnalités, les pages, la recherche des sports et
la relecture du code. Les commits indiquent donc qui a envoyé le code, pas
toujours qui l'a écrit.

Chacun a aussi pris en charge certaines parties :

- **Ivan** : schéma, base de données locale, certaines classes et managers
  (POO), textes des sports, page admin et page profil.
- **Maïssam** : maquettes, CSS, base de données en ligne, certaines classes,
  traductions, e-mails et mise en ligne sur Infomaniak (hébergement, nom de
  domaine, déploiement en SFTP).

## Lancer le projet en local

Il faut [Git](https://git-scm.com/) et
[Docker Desktop](https://www.docker.com/products/docker-desktop/), démarré.

1. Cloner le dépôt et entrer dans le dossier :

   ```bash
   git clone https://github.com/maisscorn/ProjetLibre-Maissam-Ivan.git
   cd ProjetLibre-Maissam-Ivan
   ```

2. Créer les deux fichiers de configuration. Ils ne sont pas sur Git, car ils
   contiennent des mots de passe. Les valeurs des exemples conviennent en local.

   ```bash
   cp config/database.exemple.ini config/database.ini
   cp config/mail.exemple.ini config/mail.ini
   ```

3. Démarrer les conteneurs :

   ```bash
   docker compose up -d
   ```

4. Remplir la base de données : ouvrir phpMyAdmin (http://localhost:9090), se
   connecter avec `username` / `password`, puis importer `src/script.sql`.

   > Ce script efface et recrée toutes les tables.

5. Ouvrir le site : http://localhost:8080/public/index.php

| Service    | Adresse                      | Utilité                  |
| ---------- | ---------------------------- | ------------------------ |
| Site       | http://localhost:8080/public | L'application            |
| phpMyAdmin | http://localhost:9090        | Voir et modifier la base |
| Mailpit    | http://localhost:8025        | Lire les e-mails envoyés |

**Créer un admin :** s'inscrire sur le site, puis, dans phpMyAdmin, mettre
`admin` dans la colonne `role` de la table `utilisateur`. Se reconnecter
ensuite.

## Mettre en ligne sur Infomaniak

Tout se gère depuis le [Manager Infomaniak](https://manager.infomaniak.com),
après avoir créé un compte.

### 1. Obtenir un hébergement web

Infomaniak offre un hébergement aux étudiants. Maïssam l'a obtenu gratuitement
pour un an.

1. Préparer une carte ou une attestation d'étudiant à jour, une pièce d'identité
   et son adresse e-mail d'école.
2. Envoyer la demande depuis la
   [page Éducation d'Infomaniak](https://infomaniak.com/fr/education).
3. Attendre la réponse par e-mail, qui peut prendre quelques jours.

Sans statut d'étudiant, il faut commander un hébergement web payant.

### 2. Acheter un nom de domaine et créer le sous-domaine

Le nom de domaine n'est pas compris dans l'offre. Maïssam a acheté
`nesammais.ch`, puis créé le sous-domaine `progserv2.nesammais.ch` pour ce
projet.

1. Acheter un nom de domaine sur Infomaniak.
2. Dans le Manager, ouvrir la liste des hébergements, cliquer sur le menu **⋮**
   à droite de l'hébergement, puis sur **Ajouter un site**.
3. Choisir un sous-domaine créé à partir d'un domaine déjà acquis et saisir son
   nom, par exemple `progserv2`.
4. Dans les options avancées, cocher **Définir l'emplacement manuellement** et
   indiquer `/sites/progserv2.nesammais.ch/public`, car la page d'accueil se
   trouve dans `public/`. Valider et patienter quelques minutes.
5. Si le site ne s'ouvre pas en `https`, installer un
   [certificat SSL gratuit](https://www.infomaniak.com/fr/support/faq/2130/installer-un-certificat-ssl-gratuit-lets-encrypt-sur-un-site).

### 3. Créer la base de données MariaDB

1. Dans le Manager, cliquer sur le nom de l'hébergement, puis sur **Bases de
   données** dans le menu de gauche.
2. Cliquer sur **Ajouter une base de données** et lui donner un nom.
3. Dans l'onglet **Utilisateurs**, cliquer sur **Ajouter un utilisateur**,
   choisir un mot de passe et lui donner tous les droits sur cette base.
4. Noter l'hôte (`xxxx.myd.infomaniak.com`), le nom de la base, l'utilisateur et
   le mot de passe. Infomaniak ajoute un préfixe aux noms, par exemple
   `xxxx_sportsniches` : il faut le garder.

### 4. Importer les tables et les données

1. Faire une copie de `src/script.sql` et y supprimer la première ligne,
   `USE my_database;`, car la base porte un autre nom en ligne.
2. Dans **Bases de données**, cliquer sur **Se connecter à phpMyAdmin**.
3. Sélectionner la base à gauche, ouvrir l'onglet **SQL**, coller les requêtes
   copiées dans le fichier script.sql et les exécuter. Toutes les tables sont
   alors créées.

### 5. Créer l'adresse e-mail

Elle sert à envoyer l'e-mail de bienvenue. Une adresse gratuite était comprise
avec l'hébergement étudiant.

1. Dans le Manager, ouvrir **Service Mail** et l'activer pour le nom de domaine
   si ce n'est pas déjà fait.
2. Cliquer sur le service, puis sur **Créer une adresse mail**.
3. Choisir une adresse classique, par exemple `admin@votre-domaine.ch`, et noter
   son mot de passe.

### 6. Préparer les fichiers de configuration

Ces deux fichiers contiennent des mots de passe. Ils sont ignorés par Git et ne
doivent jamais être envoyés sur GitHub. De plus, le dossier `config/` se trouve
en dehors de `public/`. Ces fichiers ne peuvent donc pas être ouverts depuis un
navigateur.

`config/database.ini`, avec les valeurs de l'étape 3 :

```ini
host = 'xxxx.myd.infomaniak.com'
port = '3306'
database = 'xxxx_sportsniches'
username = 'xxxx_utilisateur'
password = 'mot-de-passe-de-la-base'
```

`config/mail.ini`, avec l'adresse de l'étape 5 :

```ini
host = "mail.infomaniak.com"
port = 465
authentication = true
username = "admin@votre-domaine.ch"
password = "mot-de-passe-de-cette-adresse"
from_email = "admin@votre-domaine.ch"
from_name = "SportsNiches"
```

Créer aussi `config/.htaccess`, qui empêche d'ouvrir ces fichiers depuis un
navigateur :

```apache
Require all denied
```

### 7. Envoyer les fichiers sur le serveur

1. Dans le Manager, cliquer sur l'hébergement, puis sur **FTP / SSH** et
   **Ajouter**. Créer un compte de type **FTP + SSH**.
2. Installer [WinSCP](https://winscp.net/) et créer une connexion **SFTP**
   (port 22) avec l'hôte, l'utilisateur et le mot de passe de ce compte.
3. Ouvrir le dossier `/sites/progserv2.nesammais.ch`.
4. Y glisser les dossiers `public/`, `src/` et `config/`.

### 8. Vérifier le site

1. Ouvrir le site et afficher la page d'un sport : si elle s'affiche, la base
   est bien reliée.
2. Créer un compte et vérifier que l'e-mail de bienvenue arrive, aussi dans les
   spams.
3. Essayer d'ouvrir `/config/mail.ini` dans le navigateur : une erreur 403 ou
   404 doit apparaître.

Pour une mise à jour, renvoyer les fichiers modifiés par SFTP, puis recharger la
page avec Ctrl+F5.

## Utilisation de l'intelligence artificielle

### Ivan

**Outil :** Claude (Anthropic), surtout Claude Code.

**Quand :** pendant tout le projet, de septembre 2026 à janvier 2027.

**Comment :**

- **Réfléchir avant de coder** : comparer plusieurs façons de faire et choisir
  la plus simple à comprendre.
- **Écrire du code** : une partie du code a été rédigée par Claude, surtout les
  tâches répétitives. Pour d'autres parties, j'ai écrit une première version,
  puis Claude a signalé les erreurs et proposé des corrections, que j'ai parfois
  reprises telles quelles.
- **Relire et documenter** : relecture du code, aide à la rédaction de ce README
  et préparation de l'oral.

Avant chaque envoi sur Git, j'ai relu le code et testé le site en local. Quand
le résultat ne convenait pas, je l'ai modifié ou j'ai changé de méthode.

**Pourquoi :** gagner du temps sur les tâches répétitives, corriger mes erreurs
plus vite et comprendre pourquoi une solution fonctionne.

### Maïssam

**Outil :** Claude (Anthropic).

**Quand :** surtout à partir de fin novembre 2026, pour le CSS, la traduction,
les comptes et les e-mails.

**Ce que j'ai fait sans IA :** les maquettes et la direction artistique et toute
la mise en ligne sur Infomaniak (fichiers de config).

**Comment :** avec un projet créé sur Claude. Dans ce projet, j'ai ajouté tous
les documents nécessaires pour que, quand je pose une question à l'IA, elle
sache me répondre selon mes connaissances. Je lui ai fourni les cours pour
lesquels j'avais besoin d'aide, pour qu'elle sache à quel point développer. Je
relisais toujours le code PHP après, pour être sûre de comprendre.

- **Comprendre** : je lui ai demandé d'expliquer les notions du cours que je ne
  comprenais pas, le code et les messages d'erreur, souvent étape par étape.
- **Corriger et relire** : je lui ai envoyé mes fichiers et des captures d'écran
  pour trouver plus vite un bug ou un oubli.
- **Écrire du code** : Claude a rédigé une bonne partie du code sur lequel j'ai
  travaillé : une première version du CSS à partir de notre maquette, le système
  de traduction et les pages de connexion, de favoris et de création de sport.
  J'ai ensuite intégré ce code, testé le résultat et demandé ou fait des
  modifications.

**Pourquoi :** surtout pour avancer au rythme du cours, être débloquée plus vite
et mieux comprendre le code pour pouvoir l'expliquer. Nous avions beaucoup
d'autres projets en parallèle et devions faire des compromis dans chacun d'eux.
Celui-ci demandait d'assimiler beaucoup de notions et de rendre un travail
chaque semaine, il fallait donc se mettre à jour et comprendre rapidement. Dans
une telle situation, l'IA est aujourd'hui un soutien non négligeable.

## Conclusion

La collaboration a bien fonctionné, nous nous disions franchement ce qui nous
plaisait ou non, et chacun pouvait compter sur l'autre. D'un côté, Ivan
s'occupait de tous les tests en local ; de l'autre, Maïssam se chargeait de
toute la mise en ligne. Nous avions ainsi déjà deux charges distinctes. Le reste
se répartissait selon les disponibilités et les connaissances de chacun.

### Difficultés et solutions

- **Le temps.** Au début, Ivan voulait coder avec le moins d'aide possible. Le
  rythme du projet ne le permettait pas, il a donc utilisé Claude davantage.
  Maïssam a mis du temps à entrer dans le projet, surtout à cause de doutes et
  de difficultés de compréhension. Grâce à l'aide de son camarade, le projet
  prenait de plus en plus sens et elle a enfin retrouvé de la motivation.
- **Comprendre tout le code.** Le temps gagné avec l'IA a demandé un autre
  travail : pouvoir expliquer chaque partie. Nous avons choisi les solutions les
  plus simples, testé en local et relu le code ensemble.
- **La protection contre les attaques CSRF.** Nous ne connaissions pas ce type
  d'attaque. Un code secret, gardé dans la session et caché dans chaque
  formulaire, permet de refuser les formulaires envoyés depuis un autre site.
- **Passer du site en ligne au local.** Maïssam travaillait surtout sur le site
  en ligne. Quand elle a voulu faire un test en local, le site plantait
  constamment, car `database.ini` pointait encore vers la base d'Infomaniak.
  Elle a compris qu'il fallait une configuration par environnement : une pour le
  local, une pour le site en ligne. Comme Ivan avait déjà toute la configuration
  en local, elle lui a finalement demandé de faire le test, et cela a
  fonctionné. La solution pour Maïssam était de remettre les valeurs de Docker
  dans `database.ini`, puis d'importer `script.sql` dans la base locale. Les
  identifiants d'Infomaniak restent uniquement sur le serveur.
- **Garder les mots de passe hors de Git.** Au début du projet, nous avons fait
  une erreur : le mot de passe de la base de données était écrit directement
  dans `index.php`. Après le push, il était donc visible sur GitHub. Nous avons
  changé ce mot de passe sur Infomaniak et déplacé les identifiants dans
  `config/database.ini`, un fichier ignoré par Git. L'ancien reste visible dans
  l'historique du dépôt, mais il ne fonctionne plus. Nous avons ensuite appliqué
  la même règle à `mail.ini`, pour les e-mails.
- **Passer de la maquette au vrai site.** Une fois codé, le premier design
  ressemblait à la maquette, mais le résultat ne nous plaisait plus vraiment.
  Maïssam a donc retravaillé le CSS avec Claude, en « vibe coding », pour rendre
  certaines parties du site plus modernes et attrayantes.

### Ce que nous avons appris avec ce projet

- Gérer une base de données avec phpMyAdmin, en local puis en ligne.
- Envoyer des e-mails avec PHPMailer.
- Traduire un site en deux langues.
- Protéger des formulaires contre les attaques CSRF.
- Utiliser des sessions et des cookies.
- Créer de nouvelles fonctionnalités : connexion, déconnexion, ajout de sports.

### Améliorations possibles

- Ajouter des sports, des vidéos et des textes plus complets.
- Donner plus de valeur au compte, avec des suggestions adaptées aux sports
  préférés et davantage de fonctionnalités pour les utilisateurs inscrits.
- Proposer des clubs où essayer un sport, selon la région de l'utilisateur.
- Traduire automatiquement en anglais les sports ajoutés par les utilisateurs.
