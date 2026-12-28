# Sports niches

Site web qui fait découvrir des sports méconnus et atypiques, parce que le
sport ne se limite pas au football et au basket.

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
| Proposer un nouveau sport                       |          |          ✅          |  ✅   |
| Modifier son profil                             |          |          ✅          |  ✅   |
| Modifier ou supprimer un sport                  |          |                      |  ✅   |
| Changer le rôle d'un utilisateur                |          |                      |  ✅   |

## L'équipe

Nous avons fait la plus grande partie du projet à deux, souvent sur le même
ordinateur : le choix des fonctionnalités, les pages, la recherche des sports
et la relecture du code. Les commits indiquent donc qui a envoyé le code, pas
toujours qui l'a écrit.

Chacun a aussi pris en charge certaines parties :

- **Ivan** : base de données, classes et managers (POO), textes des sports,
  page admin et page profil.
- **Maïssam** : maquettes et direction artistique, CSS, photos, e-mails et mise
  en ligne sur Infomaniak.

## Lancer le projet en local

Il faut [Git](https://git-scm.com/) et
[Docker Desktop](https://www.docker.com/products/docker-desktop/), démarré.

1. Cloner le dépôt et entrer dans le dossier :

   ```bash
   git clone https://github.com/maisscorn/ProjetLibre-Maissam-Ivan.git
   cd ProjetLibre-Maissam-Ivan
   ```

2. Créer les deux fichiers de configuration. Ils ne sont pas sur Git, car ils
   contiennent des mots de passe. Les valeurs des exemples conviennent en
   local.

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

| Service    | Adresse                      | Utilité                      |
| ---------- | ---------------------------- | ---------------------------- |
| Site       | http://localhost:8080/public | L'application                |
| phpMyAdmin | http://localhost:9090        | Voir et modifier la base     |
| Mailpit    | http://localhost:8025        | Lire les e-mails envoyés     |

**Créer un admin :** s'inscrire sur le site, puis, dans phpMyAdmin, mettre
`admin` dans la colonne `role` de la table `utilisateur`. Se reconnecter
ensuite.

## Mettre en ligne sur Infomaniak

<!-- À compléter par Maïssam -->

## Utilisation de l'intelligence artificielle

### Ivan

**Outil :** Claude (Anthropic), surtout Claude Code.

**Quand :** pendant tout le projet, de septembre 2026 à janvier 2027.

**Comment :**

- **Réfléchir avant de coder** : comparer plusieurs façons de faire et choisir la
  plus simple à comprendre.
- **Écrire du code** : une partie du code a été rédigée par Claude, surtout les
  tâches répétitives. Pour d'autres parties, j'ai écrit une première version,
  puis Claude a signalé les erreurs et proposé des corrections, que j'ai
  parfois reprises telles quelles.
- **Relire et documenter** : relecture du code, aide à la rédaction de ce README
  et préparation de l'oral.

Avant chaque envoi sur Git, j'ai relu le code et testé le site en local. Quand
le résultat ne convenait pas, je l'ai modifié ou j'ai changé de méthode.

**Pourquoi :** gagner du temps sur les tâches répétitives, corriger mes erreurs
plus vite et comprendre pourquoi une solution fonctionne.

### Maïssam

<!-- À compléter par Maïssam : outil, quand, comment, pourquoi -->

## Conclusion

La collaboration a bien fonctionné : nous nous disions franchement ce qui nous
plaisait ou non, et chacun pouvait compter sur l'autre. Partager le travail,
par exemple en confiant la mise en ligne à Maïssam, a allégé la charge.

### Difficultés et solutions

- **Le temps.** Au début, Ivan voulait coder avec le moins d'aide possible. Le
  rythme du projet ne le permettait pas, il a donc utilisé Claude davantage.
- **Comprendre tout le code.** Le temps gagné avec l'IA a demandé un autre
  travail : pouvoir expliquer chaque partie. Nous avons choisi les solutions
  les plus simples, testé en local et relu le code ensemble.
- **La protection contre les attaques CSRF.** Nous ne connaissions pas ce type
  d'attaque. Un code secret, gardé dans la session et caché dans chaque
  formulaire, permet de refuser les formulaires envoyés depuis un autre site.

<!-- Maïssam : ajouter ici tes difficultés et tes solutions, et corriger si besoin -->

### Ce que nous avons appris

- Gérer une base de données avec phpMyAdmin, en local puis en ligne.
- Envoyer des e-mails avec PHPMailer.
- Traduire un site en deux langues.
- Protéger des formulaires contre les attaques CSRF.

### Améliorations possibles

- Ajouter des sports, des vidéos et des textes plus complets.
- Donner plus de valeur au compte, avec des suggestions et une newsletter
  adaptées aux sports préférés.
- Proposer des clubs où essayer un sport, selon la région de l'utilisateur.
