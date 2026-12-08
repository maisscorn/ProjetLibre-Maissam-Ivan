USE my_database;

DROP TABLE IF EXISTS suivre;
DROP TABLE IF EXISTS image;
DROP TABLE IF EXISTS sport;
DROP TABLE IF EXISTS categorie;
DROP TABLE IF EXISTS utilisateur;

CREATE TABLE utilisateur (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom            VARCHAR(50)  NOT NULL,
    prenom         VARCHAR(50)  NOT NULL,
    date_naissance DATE NOT NULL,
    email          VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe   VARCHAR(255) NOT NULL,  -- stocke le hash de password_hash()
    role           ENUM('utilisateur', 'admin') NOT NULL DEFAULT 'utilisateur'
);

CREATE TABLE categorie (
    id_categorie INT AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(100) NOT NULL UNIQUE,
    description  TEXT,
    image        VARCHAR(255),                 -- image de la carte sur l'accueil
    -- Traductions anglaises (NULL = pas encore traduit, on affiche le français)
    nom_en         VARCHAR(100),
    description_en TEXT
);

CREATE TABLE sport (
    id_sport     INT AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(100) NOT NULL UNIQUE,
    accroche     VARCHAR(255),
    origine      VARCHAR(255),
    joueurs      VARCHAR(255),
    terrain      VARCHAR(255),
    contact      VARCHAR(255),
    description  TEXT NOT NULL,                -- « En quoi ça consiste »
    regles       TEXT NOT NULL,                -- une règle par ligne
    materiel     TEXT,                         -- un élément par ligne
    qualites     TEXT,                         -- une qualité par ligne
    -- Traductions anglaises (NULL = pas encore traduit, on affiche le français)
    nom_en         VARCHAR(100),
    accroche_en    VARCHAR(255),
    origine_en     VARCHAR(255),
    joueurs_en     VARCHAR(255),
    terrain_en     VARCHAR(255),
    contact_en     VARCHAR(255),
    description_en TEXT,
    regles_en      TEXT,
    materiel_en    TEXT,
    qualites_en    TEXT,
    id_categorie INT NOT NULL,
    id_auteur    INT,                          -- utilisateur qui a créé le sport (NULL = équipe)
    FOREIGN KEY (id_categorie) REFERENCES categorie(id_categorie),
    FOREIGN KEY (id_auteur) REFERENCES utilisateur(id_utilisateur) ON DELETE SET NULL
);

CREATE TABLE image (
    id_image INT AUTO_INCREMENT PRIMARY KEY,
    url      VARCHAR(255) NOT NULL,
    legende  VARCHAR(255),
    id_sport INT NOT NULL,
    FOREIGN KEY (id_sport) REFERENCES sport(id_sport) ON DELETE CASCADE
);

CREATE TABLE suivre (
    id_utilisateur INT NOT NULL,
    id_sport       INT NOT NULL,
    PRIMARY KEY (id_utilisateur, id_sport),
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE,
    FOREIGN KEY (id_sport) REFERENCES sport(id_sport) ON DELETE CASCADE
);

-- Données : catégories
INSERT INTO categorie (nom, description, image) VALUES
    ('Les « jeux vidéo dans la vraie vie »', 'Des sports qui transposent à l''échelle réelle l''univers d''un jeu, d''un film ou d''un livre. On y retrouve le côté fun et décalé d''un jeu vidéo, mais avec de vrais efforts physiques.', 'img/bubble-football-1.jpg'),
    ('Les sports à « objet bizarre »', 'Des disciplines construites autour d''un accessoire improbable (cheval en bois, tronc d''arbre, botte en caoutchouc). Le principe est simple, mais la technique et la force comptent plus qu''on ne le pense.', 'img/hobby-horsing-1.jpg'),
    ('Les sports « extrêmes mais pas trop connus »', 'Des activités qui jouent avec l''équilibre, le vide, l''eau ou la ville, entre prise de risque et maîtrise technique.', 'img/rugby-subaquatique-1.jpg'),
    ('Les sports « course » insolites', 'Des courses où l''on remplace le sprint classique par un objet ou un défi absurde, dans une ambiance festive mais compétitive.', 'img/timbersports-1.jpg'),
    ('Les sports combinés', 'Des mélanges de plusieurs sports ou règles existantes, comme du volley sur trampoline ou du foot avec une balle géante. Ils misent sur la coordination, le jeu d''équipe et le spectacle.', 'img/cheese-rolling-1.jpg');

-- Données : sports
INSERT INTO sport (nom, accroche, origine, joueurs, terrain, contact, description, regles, materiel, qualites, id_categorie) VALUES
    ('Quidditch (Quadball)', 'Le sport né de la saga Harry Potter, pratiqué un balai entre les jambes.', 'États-Unis, 2005 (Middlebury College, Vermont)', '7 par équipe sur le terrain', 'Ovale d''environ 55 × 33 m, avec 3 cerceaux à chaque extrémité', 'Oui, plaquages encadrés', 'Le quadball est la version réelle du Quidditch imaginé dans Harry Potter. Les joueurs courent avec un balai (un simple tuyau) coincé entre les jambes, ce qui oblige à jouer d''une seule main et rend chaque action plus compliquée qu''elle n''en a l''air.

C''est un mélange de rugby, de handball et de balle au prisonnier : on se passe une balle, on tire dans des cerceaux et on esquive des projectiles. Il se pratique en équipes mixtes, avec des règles qui favorisent l''égalité entre les genres.', 'Le Souaffle (une balle de volley dégonflée) est marqué dans l''un des trois cerceaux adverses : 10 points.
Trois balles de dodgeball, les cognards, servent à mettre des adversaires hors-jeu. Un joueur touché doit retourner toucher ses propres cerceaux avant de reprendre le jeu.
Le vif d''or est un joueur neutre en tenue jaune, avec une balle accrochée dans le dos. L''attraper rapporte un gros bonus de points et met fin au match.
Le balai doit rester entre les jambes pendant toute l''action.', 'Un balai (tuyau en PVC)
Un Souaffle et trois cognards
Six cerceaux fixes
Un maillot et des protège-dents conseillés', 'Endurance et vitesse
Coordination à une main
Sens tactique
Communication d''équipe', 1),
    ('Bubble football', 'Du foot où l''on joue enfermé dans une grosse bulle gonflable.', 'Norvège, début des années 2010', 'Généralement 5 contre 5', 'Petit terrain de foot ou de futsal', 'Oui, c''est tout le principe', 'Chaque joueur enfile une bulle gonflable transparente qui couvre le haut du corps et la tête, seules les jambes dépassent. Le but reste le même qu''au football : marquer dans le but adverse.

La différence, c''est qu''on peut foncer dans les adversaires sans se faire mal. Les chocs font rebondir les joueurs, les font rouler par terre et transforment chaque match en spectacle. Les parties sont courtes, car courir dans une bulle est très fatigant.', 'Les buts se marquent comme au football, avec les pieds.
Les charges sont autorisées, mais pas par derrière ni sur un joueur déjà à terre.
Les mains restent dans la bulle : on ne touche pas le ballon avec les mains.
Les matchs se jouent en périodes de quelques minutes, avec beaucoup de pauses.', 'Une bulle gonflable par joueur
Un ballon de football
Deux petits buts
Des chaussures de sport', 'Équilibre
Endurance
Courage dans les contacts
Sens de l''humour', 1),
    ('Chessboxing', 'Un round d''échecs, un round de boxe : le cerveau et les poings.', 'Allemagne (Berlin), 2003, d''après la BD « Froid Équateur » d''Enki Bilal', '1 contre 1', 'Un ring de boxe avec une table d''échecs', 'Oui, pendant les rounds de boxe', 'Le chessboxing alterne des rounds d''échecs et des rounds de boxe. L''idée vient d''une bande dessinée d''Enki Bilal, avant d''être transformée en vrai sport par l''artiste néerlandais Iepe Rubingh.

Toute la difficulté est de réfléchir calmement à une partie d''échecs juste après avoir encaissé des coups, le cœur encore à 180. On peut gagner aussi bien par échec et mat que par KO.', 'Le match alterne les rounds, en commençant par les échecs (jusqu''à 11 rounds au total).
On gagne par échec et mat, par KO, par abandon ou si l''adversaire dépasse son temps aux échecs.
Pendant les échecs, les joueurs portent un casque antibruit pour ne pas entendre le public.
Si personne ne gagne, les juges désignent le vainqueur.', 'Un ring de boxe
Des gants et un protège-dents
Un échiquier et une pendule
Un casque antibruit', 'Concentration
Endurance
Gestion du stress
Bon niveau aux échecs et en boxe', 1),
    ('Hobby horsing', 'L''équitation sans cheval, avec un cheval bâton et beaucoup de style.', 'Finlande, années 2000 (premiers championnats nationaux en 2012)', 'Individuel', 'Parcours d''obstacles, en salle ou en extérieur', 'Non', 'Le hobby horsing reprend les épreuves de l''équitation, mais le cheval est remplacé par un cheval bâton : une tête de cheval en tissu fixée au bout d''un manche.

Les pratiquants sautent des obstacles et réalisent des figures de dressage en imitant les allures du cheval (pas, trot, galop). Beaucoup fabriquent eux-mêmes leur cheval, ce qui fait aussi partie du plaisir.', 'Le cheval doit rester entre les jambes pendant tout le parcours.
En saut d''obstacles, chaque barre tombée ou chaque refus donne des pénalités.
En dressage, le jury note la précision, le rythme et l''élégance des mouvements.
Le parcours le plus rapide et le plus propre l''emporte.', 'Un cheval bâton
Des obstacles réglables
Une tenue d''équitation (facultative)', 'Détente et souplesse
Sens du rythme
Endurance
Créativité', 2),
    ('Lancer de botte de paille', 'Envoyer un sac de paille le plus haut possible avec une fourche.', 'Écosse, jeux des Highlands et fêtes agricoles (« sheaf toss »)', 'Individuel', 'Deux poteaux et une barre horizontale réglable', 'Non', 'Avec une fourche, l''athlète doit projeter un sac de jute rempli de paille par-dessus une barre placée en hauteur, un peu comme au saut en hauteur mais avec un objet.

Ce geste vient du travail à la ferme, quand on chargeait les bottes sur les charrettes. Aujourd''hui, c''est l''une des épreuves phares des jeux des Highlands.', 'Chaque athlète a plusieurs essais pour faire passer le sac au-dessus de la barre.
La barre monte après chaque tour réussi.
Après plusieurs échecs à la même hauteur, l''athlète est éliminé.
Celui qui envoie le sac le plus haut gagne.', 'Une fourche
Un sac de jute rempli de paille
Deux poteaux et une barre', 'Puissance des jambes et du dos
Coordination
Technique de lancer', 2),
    ('Lancer de tronc (Caber toss)', 'Faire basculer un tronc d''arbre de plusieurs mètres, bien droit.', 'Écosse, jeux des Highlands', 'Individuel', 'Un terrain en herbe', 'Non', 'L''athlète soulève un long tronc d''arbre ébranché (le « caber »), le tient à la verticale contre lui, court quelques pas puis le lance pour le faire basculer par-dessus lui-même.

Contrairement à ce qu''on pourrait croire, on ne cherche pas à lancer le plus loin possible : le but est que le tronc retombe le plus droit possible, comme l''aiguille d''une montre sur midi.', 'Le tronc doit retomber sur l''extrémité opposée à celle qu''on tenait.
Le jury note la direction de la chute : un lancer parfait pointe vers « midi ».
Chaque athlète a plusieurs essais.
Un tronc qui ne bascule pas complètement est noté selon l''angle atteint.', 'Un tronc d''environ 5 à 6 m, de plusieurs dizaines de kilos
Le kilt traditionnel', 'Force
Équilibre
Gainage
Précision du geste', 2),
    ('Lancer de bottes en caoutchouc', 'Le lancer de javelot version bottes de pluie.', 'Finlande et Royaume-Uni (« welly wanging »)', 'Individuel', 'Un couloir de lancer en herbe', 'Non', 'Le principe est simple : lancer une botte en caoutchouc le plus loin possible. Né dans les fêtes de village, ce sport a aujourd''hui ses compétitions officielles et même ses championnats du monde.

Chaque lanceur a sa technique : lancer par-dessus l''épaule, en tournant comme au marteau, ou d''une seule main vers l''avant. La forme de la botte rend sa trajectoire difficile à maîtriser.', 'On lance depuis derrière une ligne, sans la dépasser.
La botte doit retomber à l''intérieur du couloir de lancer.
La distance est mesurée jusqu''au point où la botte touche le sol.
Chaque lanceur a plusieurs essais, seul le meilleur compte.', 'Une botte en caoutchouc réglementaire
Un mètre ruban pour mesurer', 'Coordination
Puissance du bras
Technique
Régularité', 2),
    ('Pelote basque à main nue', 'Frapper une balle dure contre un mur, sans raquette ni gant.', 'Pays basque (France et Espagne)', '1 contre 1 ou 2 contre 2', 'Un fronton (mur) en plein air ou couvert', 'Non', 'La pelote est une petite balle très dure, recouverte de cuir. À main nue, les joueurs la frappent contre un mur avec la paume de la main, sans aucun instrument.

C''est la forme la plus traditionnelle de la pelote basque. Elle demande des mains endurcies : les joueurs protègent leurs doigts avec des bandes, mais les impacts restent douloureux.', 'La balle doit frapper le mur au-dessus de la ligne prévue.
Après le mur, elle ne doit pas rebondir plus d''une fois au sol avant d''être renvoyée.
Une faute donne le point à l''adversaire.
La partie se joue en un nombre de points fixé à l''avance.', 'Une pelote en cuir
Des bandes de protection pour les mains
Un fronton', 'Réflexes
Puissance de frappe
Endurance
Résistance à la douleur', 2),
    ('Slackline / Highline', 'Marcher sur une sangle tendue, parfois au-dessus du vide.', 'États-Unis, fin des années 1970 (grimpeurs de Yosemite)', 'Individuel', 'Une sangle tendue entre deux points (arbres, falaises)', 'Non', 'La slackline consiste à marcher en équilibre sur une sangle plate et souple, tendue entre deux points. Contrairement au funambule, la sangle bouge et rebondit sous les pieds.

La highline est sa version extrême : la sangle est installée en hauteur, entre deux falaises ou deux bâtiments. Le pratiquant est alors attaché à la sangle par une longe pour sa sécurité.', 'En pratique libre, il n''y a pas de règle officielle : on avance, on tient, on recommence.
En highline, on est toujours relié à la sangle par un baudrier et une longe.
En compétition (trickline), les figures sont notées par un jury.
On protège toujours les arbres qui servent d''ancrage.', 'Une sangle
Un système de tension
Des protections d''arbres
Un baudrier et une longe (highline)', 'Équilibre
Concentration
Gainage
Maîtrise de la peur', 3),
    ('Parkour', 'La ville devient un terrain de jeu : courir, sauter, grimper.', 'France (Lisses et Évry), fin des années 1980, avec David Belle et les Yamakasi', 'Individuel ou en groupe', 'La ville : murs, rampes, toits, escaliers', 'Non', 'Le parkour consiste à se déplacer d''un point à un autre le plus efficacement possible, en franchissant les obstacles qui se trouvent sur le chemin : sauts, escalades, roulades, passages de murs.

Né en banlieue parisienne, il s''est fait connaître dans le monde entier grâce aux films et aux vidéos. C''est autant un sport qu''une manière de regarder différemment son environnement.', 'Pas d''arbitre en pratique libre : chacun avance à son rythme.
La sécurité passe avant tout : on progresse étape par étape.
On respecte les lieux et les personnes autour.
Il existe des compétitions de vitesse et de style, notées par des juges.', 'Des chaussures légères avec une bonne adhérence
Une tenue souple', 'Force
Agilité
Coordination
Confiance en soi', 3),
    ('Pétanque en bateau', 'La pétanque, mais sur un terrain qui flotte et qui bouge.', 'Paris, croisières sur la Seine (concept lancé en 2018)', 'En équipes de 1 à 3, comme la pétanque', 'Le toit d''un bateau en navigation', 'Non', 'On reprend les règles classiques de la pétanque, mais le terrain est installé sur le toit d''un bateau qui navigue. Les mouvements de l''eau et les virages rendent chaque lancer imprévisible.

C''est surtout une activité festive, mais elle demande une vraie adresse : il faut adapter son geste au roulis du bateau.', 'On lance d''abord le cochonnet, puis chaque équipe essaie de placer ses boules au plus près.
À la fin de chaque mène, l''équipe la plus proche marque un point par boule mieux placée que la meilleure boule adverse.
On lance toujours depuis le cercle, les pieds au sol.
La première équipe à 13 points gagne.', 'Des boules et un cochonnet
Un cercle de lancer
Un bateau', 'Précision
Concentration
Équilibre
Esprit d''équipe', 3),
    ('Extreme ironing', 'Repasser son linge au sommet d''une montagne… ou sous l''eau.', 'Royaume-Uni (Leicester), 1997, par Phil Shaw', 'Individuel ou en équipe', 'N''importe où, plus c''est insolite, mieux c''est', 'Non', 'Le repassage extrême mélange un sport extrême (escalade, plongée, ski…) et une tâche ménagère : repasser du linge dans un endroit improbable.

Le concept est né comme une blague, mais il a vite fait le tour du monde. Les pratiquants rivalisent d''imagination pour trouver les lieux les plus fous où sortir leur planche à repasser.', 'On emporte une vraie planche à repasser, un fer et du linge.
Le linge doit être réellement repassé sur place.
Une photo sert de preuve de l''exploit.
La sécurité du sport pratiqué reste prioritaire.', 'Une planche à repasser
Un fer à repasser
Du linge
L''équipement du sport pratiqué', 'Endurance
Créativité
Sang-froid
Sens de l''humour', 3),
    ('Rugby subaquatique', 'Un match de rugby en trois dimensions, au fond de la piscine.', 'Allemagne (Cologne), 1961', '6 par équipe dans l''eau, avec des remplaçants', 'Un bassin profond de 3,5 à 5 m, avec un panier au fond de chaque côté', 'Oui', 'Le rugby subaquatique se joue entièrement sous l''eau, en apnée. Le ballon est rempli d''eau salée : il coule au lieu de flotter, ce qui permet de jouer au fond du bassin.

Comme on peut attaquer par le haut, par le bas ou par les côtés, c''est un des rares sports qui se jouent vraiment en trois dimensions. Il ne faut pas le confondre avec le hockey subaquatique, qui se joue avec une crosse et un palet.', 'On marque en déposant le ballon dans le panier adverse, au fond du bassin.
Le ballon ne doit jamais sortir de l''eau.
On ne peut attaquer que le joueur qui porte le ballon.
Les joueurs remontent régulièrement respirer et sont remplacés pendant le match.', 'Palmes, masque et tuba
Un bonnet avec protège-oreilles
Un ballon rempli d''eau salée
Deux paniers', 'Apnée
Endurance
Vision du jeu
Communication sans parler', 3),
    ('Course de lits', 'Pousser un lit sur roulettes, avec un passager allongé dessus.', 'Royaume-Uni (Knaresborough, depuis 1966) et fêtes de village', 'Une équipe de pousseurs et un passager', 'Les rues de la ville, parfois avec un passage dans l''eau', 'Non', 'Chaque équipe construit ou décore un lit monté sur roulettes. Un membre de l''équipe s''allonge dessus pendant que les autres le poussent le plus vite possible à travers la ville.

La course mêle vraie compétition et grande fête : les équipes sont souvent déguisées et le public vient autant pour rire que pour voir qui gagne.', 'Le passager doit rester sur le lit pendant toute la course.
Le lit doit franchir la ligne d''arrivée en entier, avec son passager.
Le lit ne doit avoir aucun moteur : seule la force des pousseurs compte.
Un prix récompense souvent le meilleur déguisement.', 'Un lit sur roulettes
Des casques
Des déguisements', 'Vitesse
Coordination d''équipe
Endurance
Créativité', 4),
    ('Course de fromages (Cheese rolling)', 'Dévaler une colline très raide pour rattraper une meule de fromage.', 'Angleterre, Cooper''s Hill (Gloucestershire), tradition ancienne', 'Plusieurs dizaines de coureurs par course', 'Une colline extrêmement raide', 'Non, mais les chutes sont nombreuses', 'Une meule de fromage (un Double Gloucester de quelques kilos) est lâchée du haut de la colline. Une seconde plus tard, les coureurs s''élancent derrière elle.

La pente est si raide que presque personne ne reste debout : on court, on tombe, on roule. Le fromage va trop vite pour être rattrapé, alors c''est le premier coureur en bas qui gagne.', 'Le départ est donné juste après le lâcher du fromage.
Le premier à franchir la ligne en bas de la colline gagne.
Le vainqueur repart avec la meule de fromage.
Il n''est pas obligatoire de rester debout.', 'Une meule de Double Gloucester
Une colline
Des secouristes', 'Courage
Vitesse
Souplesse
Résistance aux chocs', 4),
    ('Course de cuvettes de WC', 'Des caisses à savon construites autour d''une vraie cuvette de toilettes.', 'États-Unis, fêtes de quartier (par ex. Hampdenfest à Baltimore)', 'Un pilote par véhicule', 'Une rue en pente', 'Non', 'Les participants construisent un petit véhicule sans moteur dont le siège est… une cuvette de WC. Ils descendent ensuite une rue en pente, uniquement grâce à la gravité.

Comme pour les courses de caisses à savon, il faut un véhicule bien construit et un pilote qui sait prendre les virages. La décoration compte aussi pour le public.', 'Aucun moteur n''est autorisé : seule la pente fait avancer le véhicule.
Le véhicule doit intégrer une vraie cuvette de toilettes.
Les courses se font par manches, le plus rapide gagne.
Le casque est obligatoire.', 'Une cuvette de WC
Un châssis à roulettes avec des freins
Un casque', 'Créativité
Bricolage
Pilotage
Sens de l''humour', 4),
    ('Course de bûcherons (Timbersports)', 'Haches et scies contre la montre : le sport des bûcherons.', 'Compétitions de bûcherons d''Australie, de Nouvelle-Zélande et d''Amérique du Nord ; série STIHL TIMBERSPORTS depuis 1985', 'Individuel ou relais par équipe', 'Une scène avec des billes de bois', 'Non', 'Les athlètes doivent couper des billes de bois le plus vite possible, à la hache ou à la scie. Chaque épreuve dure souvent moins d''une minute.

Ce sport vient du travail des bûcherons, qui comparaient leur rapidité. Aujourd''hui, il a ses championnats du monde, retransmis à la télévision.', 'La série comporte six disciplines, à la hache, à la scie et à la tronçonneuse.
Chaque épreuve est chronométrée : le plus rapide gagne.
La coupe doit rester entre les marques tracées sur le bois, sinon il y a pénalité.
Les protections sont obligatoires.', 'Des haches de compétition
Des scies et des tronçonneuses
Des billes de bois
Des protections', 'Force
Précision
Explosivité
Maîtrise des outils', 4),
    ('Course de dragon boat', 'Vingt pagayeurs, un tambour et un bateau en forme de dragon.', 'Chine, il y a plus de 2000 ans (fête des bateaux-dragons)', '20 pagayeurs, un batteur et un barreur', 'Un plan d''eau, courses souvent de 200 ou 500 m', 'Non', 'Le dragon boat se court sur de longs bateaux décorés d''une tête et d''une queue de dragon. Les pagayeurs sont assis deux par deux et doivent pagayer exactement en même temps.

À l''avant, un batteur donne le rythme avec un tambour ; à l''arrière, un barreur dirige le bateau. C''est un sport d''équipe par excellence : un seul pagayeur en décalage ralentit tout le bateau.', 'Le départ est donné bateaux arrêtés, sur une ligne.
Chaque bateau reste dans son couloir.
L''arrivée est prise quand l''avant du bateau franchit la ligne.
Tous les membres de l''équipe doivent finir la course à bord.', 'Un bateau-dragon
Des pagaies
Un tambour
Des gilets de sauvetage', 'Synchronisation
Puissance
Endurance
Esprit d''équipe', 4),
    ('Ultimate frisbee', 'Un sport collectif avec un disque, et sans arbitre.', 'États-Unis, 1968 (lycée de Maplewood, New Jersey)', '7 contre 7', 'Environ 100 × 37 m, avec une zone d''en-but de chaque côté', 'Non', 'L''ultimate mélange des éléments du football américain, du basket et du netball, mais avec un disque. Pour marquer, il faut attraper le disque dans la zone d''en-but adverse.

Sa particularité : il n''y a pas d''arbitre, même en compétition. Les joueurs règlent eux-mêmes les fautes grâce à « l''esprit du jeu », une règle de respect et de fair-play.', 'On ne peut pas courir avec le disque : il faut s''arrêter et faire une passe.
Le porteur a 10 secondes pour lancer.
Si le disque tombe ou est intercepté, l''autre équipe récupère la possession.
Les joueurs s''arbitrent eux-mêmes.', 'Un disque de 175 g
Des plots pour délimiter le terrain', 'Vitesse
Précision
Lecture du jeu
Fair-play', 5),
    ('Bossaball', 'Du volley sur trampoline, avec les pieds, en musique.', 'Espagne, 2005, inventé par le Belge Filip Eyckmans', '4 ou 5 par équipe', 'Une structure gonflable avec un trampoline de chaque côté du filet', 'Non', 'Le bossaball mélange le volley, le football, la gymnastique et la capoeira. Le terrain est entièrement gonflable, et un trampoline au centre de chaque camp permet des sauts spectaculaires.

On peut jouer la balle avec les mains comme au volley, mais aussi avec les pieds et la tête. Les matchs se jouent souvent en musique, ce qui donne une ambiance de fête.', 'La balle doit passer au-dessus du filet et tomber dans le camp adverse.
On peut toucher la balle avec tout le corps.
Une balle qui touche le trampoline adverse rapporte plus de points.
Le nombre de touches par équipe est limité.', 'Un terrain gonflable avec trampolines
Un ballon
Un filet', 'Détente
Acrobatie
Coordination
Jeu d''équipe', 5),
    ('Sepak takraw', 'Le volley qui se joue avec les pieds et des ciseaux retournés.', 'Asie du Sud-Est (Malaisie, Thaïlande)', '3 contre 3', 'La taille d''un terrain de badminton, avec un filet d''environ 1,5 m', 'Non', 'Le sepak takraw ressemble au volley-ball, mais on n''a pas le droit d''utiliser les mains. Les joueurs frappent une petite balle tressée avec les pieds, les genoux, la poitrine et la tête.

Pour smasher, les joueurs sautent et frappent la balle par-dessus leur tête avec le pied, en faisant un retourné acrobatique. C''est l''un des sports les plus spectaculaires d''Asie.', 'Interdiction de toucher la balle avec les mains et les bras.
Chaque équipe a au maximum 3 touches pour renvoyer la balle.
Le service se fait au pied, depuis un cercle.
Les sets se jouent en 21 points.', 'Une balle en rotin ou en plastique tressé
Un filet', 'Souplesse
Acrobatie
Détente
Précision du pied', 5),
    ('Kin-Ball', 'Trois équipes et un ballon géant de 1,22 m de diamètre.', 'Québec (Canada), 1986, par Mario Demers', '3 équipes de 4', 'Un gymnase', 'Non', 'Le Kin-Ball se joue avec un ballon géant mais très léger, et surtout à trois équipes en même temps, ce qui le rend unique.

L''équipe qui a le ballon le frappe et désigne une autre équipe, qui doit le rattraper avant qu''il touche le sol. Tout le monde participe : c''est un sport pensé pour la coopération.', 'Avant de frapper, l''équipe annonce « Omnikin » suivi de la couleur d''une équipe adverse.
L''équipe désignée doit rattraper le ballon avant qu''il touche le sol.
Si elle échoue, les deux autres équipes marquent un point.
Tous les joueurs de l''équipe qui frappe doivent toucher le ballon.', 'Un ballon de 1,22 m
Des chasubles de trois couleurs', 'Coopération
Réactivité
Coordination
Communication', 5),
    ('Jorkyball', 'Du foot à deux contre deux, dans une cage vitrée.', 'France, fin des années 1980', '2 contre 2', 'Une cage d''environ 10 × 5 m, entourée de vitres et de filets', 'Limité', 'Le jorkyball est un football en format réduit, joué à deux contre deux dans une petite cage fermée. Le ballon rebondit sur les murs et ne sort jamais du terrain.

Le jeu est très rapide : il faut des réflexes, une bonne technique de balle et une parfaite entente avec son coéquipier.', 'Chaque équipe compte deux joueurs, sans gardien attitré.
Les rebonds sur les parois sont autorisés et font partie du jeu.
On marque en envoyant le ballon dans le petit but adverse.
Les matchs se jouent en plusieurs manches courtes.', 'Un ballon de football
Une cage de jorkyball
Des chaussures de salle', 'Technique
Réflexes
Entente à deux
Endurance', 5);

-- Données : images (2 par sport, fichiers dans public/img/)
INSERT INTO image (url, legende, id_sport) VALUES
    ('img/quidditch-1.jpg', 'Quidditch (Quadball)', 1),
    ('img/quidditch-2.jpg', 'Quidditch (Quadball) en action', 1),
    ('img/bubble-football-1.jpg', 'Bubble football', 2),
    ('img/bubble-football-2.jpg', 'Bubble football en action', 2),
    ('img/chessboxing-1.jpg', 'Chessboxing', 3),
    ('img/chessboxing-2.jpg', 'Chessboxing en action', 3),
    ('img/hobby-horsing-1.jpg', 'Hobby horsing', 4),
    ('img/hobby-horsing-2.jpg', 'Hobby horsing en action', 4),
    ('img/lancer-botte-de-paille-1.jpg', 'Lancer de botte de paille', 5),
    ('img/lancer-botte-de-paille-2.jpg', 'Lancer de botte de paille en action', 5),
    ('img/caber-toss-1.jpg', 'Lancer de tronc (Caber toss)', 6),
    ('img/caber-toss-2.jpg', 'Lancer de tronc (Caber toss) en action', 6),
    ('img/lancer-de-bottes-1.jpg', 'Lancer de bottes en caoutchouc', 7),
    ('img/lancer-de-bottes-2.jpg', 'Lancer de bottes en caoutchouc en action', 7),
    ('img/pelote-basque-main-nue-1.jpg', 'Pelote basque à main nue', 8),
    ('img/pelote-basque-main-nue-2.jpg', 'Pelote basque à main nue en action', 8),
    ('img/slackline-1.jpg', 'Slackline / Highline', 9),
    ('img/slackline-2.jpg', 'Slackline / Highline en action', 9),
    ('img/parkour-1.jpg', 'Parkour', 10),
    ('img/parkour-2.jpg', 'Parkour en action', 10),
    ('img/petanque-en-bateau-1.jpg', 'Pétanque en bateau', 11),
    ('img/petanque-en-bateau-2.jpg', 'Pétanque en bateau en action', 11),
    ('img/extreme-ironing-1.jpg', 'Extreme ironing', 12),
    ('img/extreme-ironing-2.jpg', 'Extreme ironing en action', 12),
    ('img/rugby-subaquatique-1.jpg', 'Rugby subaquatique', 13),
    ('img/rugby-subaquatique-2.jpg', 'Rugby subaquatique en action', 13),
    ('img/course-de-lits-1.jpg', 'Course de lits', 14),
    ('img/course-de-lits-2.jpg', 'Course de lits en action', 14),
    ('img/cheese-rolling-1.jpg', 'Course de fromages (Cheese rolling)', 15),
    ('img/cheese-rolling-2.jpg', 'Course de fromages (Cheese rolling) en action', 15),
    ('img/course-de-cuvettes-1.jpg', 'Course de cuvettes de WC', 16),
    ('img/course-de-cuvettes-2.jpg', 'Course de cuvettes de WC en action', 16),
    ('img/timbersports-1.jpg', 'Course de bûcherons (Timbersports)', 17),
    ('img/timbersports-2.jpg', 'Course de bûcherons (Timbersports) en action', 17),
    ('img/dragon-boat-1.jpg', 'Course de dragon boat', 18),
    ('img/dragon-boat-2.jpg', 'Course de dragon boat en action', 18),
    ('img/ultimate-frisbee-1.jpg', 'Ultimate frisbee', 19),
    ('img/ultimate-frisbee-2.jpg', 'Ultimate frisbee en action', 19),
    ('img/bossaball-1.jpg', 'Bossaball', 20),
    ('img/bossaball-2.jpg', 'Bossaball en action', 20),
    ('img/sepak-takraw-1.jpg', 'Sepak takraw', 21),
    ('img/sepak-takraw-2.jpg', 'Sepak takraw en action', 21),
    ('img/kin-ball-1.jpg', 'Kin-Ball', 22),
    ('img/kin-ball-2.jpg', 'Kin-Ball en action', 22),
    ('img/jorkyball-1.jpg', 'Jorkyball', 23),
    ('img/jorkyball-2.jpg', 'Jorkyball en action', 23);

-- Traductions anglaises du contenu (catégories et sports)
-- On remplit les colonnes *_en ajoutées aux tables categorie et sport.

-- Catégories
UPDATE categorie SET nom_en = '“Video games in real life”', description_en = 'Sports that bring the world of a game, film or book to real life. They keep the fun, quirky side of a video game, but with real physical effort.' WHERE id_categorie = 1;
UPDATE categorie SET nom_en = '“Weird object” sports', description_en = 'Disciplines built around an unlikely object (a wooden horse, a tree trunk, a rubber boot). The idea is simple, but technique and strength matter more than you might think.' WHERE id_categorie = 2;
UPDATE categorie SET nom_en = '“Extreme but little-known” sports', description_en = 'Activities that play with balance, heights, water or the city, between risk-taking and technical mastery.' WHERE id_categorie = 3;
UPDATE categorie SET nom_en = 'Unusual “races”', description_en = 'Races where the classic sprint is replaced by an object or an absurd challenge, in a festive but competitive atmosphere.' WHERE id_categorie = 4;
UPDATE categorie SET nom_en = 'Hybrid sports', description_en = 'Mixes of several existing sports or rules, like volleyball on a trampoline or football with a giant ball. They rely on coordination, teamwork and showmanship.' WHERE id_categorie = 5;

-- Sports (on retrouve chaque sport grâce à son nom français, qui est unique)
UPDATE sport SET
    nom_en = 'Quidditch (Quadball)',
    accroche_en = 'The sport born from the Harry Potter saga, played with a broom between your legs.',
    origine_en = 'United States, 2005 (Middlebury College, Vermont)',
    joueurs_en = '7 per team on the field',
    terrain_en = 'Oval of about 55 × 33 m, with 3 hoops at each end',
    contact_en = 'Yes, regulated tackles',
    description_en = 'Quadball is the real-life version of the Quidditch imagined in Harry Potter. Players run with a broom (a simple pipe) held between their legs, which forces them to play one-handed and makes every action harder than it looks.

It is a mix of rugby, handball and dodgeball: you pass a ball, shoot through hoops and dodge projectiles. It is played in mixed teams, with rules that promote gender equality.',
    regles_en = 'The quaffle (a deflated volleyball) is scored through one of the three opposing hoops: 10 points.
Three dodgeballs, the bludgers, are used to knock opponents out of play. A player who is hit must go back and touch their own hoops before rejoining the game.
The snitch is a neutral player dressed in yellow, with a ball attached to their back. Catching it earns a big points bonus and ends the match.
The broom must stay between the legs during the whole action.',
    materiel_en = 'A broom (PVC pipe)
A quaffle and three bludgers
Six fixed hoops
A jersey and a mouthguard recommended',
    qualites_en = 'Endurance and speed
One-handed coordination
Tactical sense
Team communication'
WHERE nom = 'Quidditch (Quadball)';

UPDATE sport SET
    nom_en = 'Bubble football',
    accroche_en = 'Football played while trapped inside a big inflatable bubble.',
    origine_en = 'Norway, early 2010s',
    joueurs_en = 'Usually 5 against 5',
    terrain_en = 'Small football or futsal pitch',
    contact_en = 'Yes, that is the whole point',
    description_en = 'Each player puts on a transparent inflatable bubble that covers the upper body and head, only the legs stick out. The goal is the same as in football: score in the opposing goal.

The difference is that you can crash into opponents without getting hurt. The impacts make players bounce, roll on the ground and turn every match into a show. Games are short, because running in a bubble is exhausting.',
    regles_en = 'Goals are scored like in football, with the feet.
Charges are allowed, but not from behind or on a player who is already down.
Hands stay inside the bubble: you never touch the ball with your hands.
Matches are played in periods of a few minutes, with lots of breaks.',
    materiel_en = 'One inflatable bubble per player
A football
Two small goals
Sports shoes',
    qualites_en = 'Balance
Endurance
Courage in contact
Sense of humour'
WHERE nom = 'Bubble football';

UPDATE sport SET
    nom_en = 'Chessboxing',
    accroche_en = 'One round of chess, one round of boxing: brains and fists.',
    origine_en = 'Germany (Berlin), 2003, based on Enki Bilal''s comic “Froid Équateur”',
    joueurs_en = '1 against 1',
    terrain_en = 'A boxing ring with a chess table',
    contact_en = 'Yes, during the boxing rounds',
    description_en = 'Chessboxing alternates rounds of chess and rounds of boxing. The idea comes from a comic by Enki Bilal, before it was turned into a real sport by Dutch artist Iepe Rubingh.

The whole challenge is to think calmly about a chess game right after taking punches, with your heart still racing. You can win by checkmate as well as by knockout.',
    regles_en = 'The match alternates rounds, starting with chess (up to 11 rounds in total).
You win by checkmate, knockout, retirement or if your opponent runs out of time at chess.
During chess, players wear noise-cancelling headphones so they cannot hear the crowd.
If nobody wins, the judges pick the winner.',
    materiel_en = 'A boxing ring
Gloves and a mouthguard
A chessboard and a clock
Noise-cancelling headphones',
    qualites_en = 'Focus
Endurance
Stress management
Good level in both chess and boxing'
WHERE nom = 'Chessboxing';

UPDATE sport SET
    nom_en = 'Hobby horsing',
    accroche_en = 'Horse riding without a horse, with a stick horse and lots of style.',
    origine_en = 'Finland, 2000s (first national championships in 2012)',
    joueurs_en = 'Individual',
    terrain_en = 'Obstacle course, indoors or outdoors',
    contact_en = 'No',
    description_en = 'Hobby horsing copies equestrian events, but the horse is replaced by a stick horse: a fabric horse head attached to the end of a pole.

Riders jump obstacles and perform dressage figures while imitating the horse''s gaits (walk, trot, gallop). Many make their own horse, which is part of the fun.',
    regles_en = 'The horse must stay between the legs for the whole course.
In show jumping, every knocked-down bar or refusal gives penalties.
In dressage, the jury scores precision, rhythm and elegance.
The fastest and cleanest round wins.',
    materiel_en = 'A stick horse
Adjustable obstacles
A riding outfit (optional)',
    qualites_en = 'Jumping power and flexibility
Sense of rhythm
Endurance
Creativity'
WHERE nom = 'Hobby horsing';

UPDATE sport SET
    nom_en = 'Sheaf toss',
    accroche_en = 'Throwing a bag of straw as high as possible with a pitchfork.',
    origine_en = 'Scotland, Highland games and farm fairs (“sheaf toss”)',
    joueurs_en = 'Individual',
    terrain_en = 'Two posts and an adjustable horizontal bar',
    contact_en = 'No',
    description_en = 'Using a pitchfork, the athlete must throw a burlap bag filled with straw over a bar set up high, a bit like the high jump but with an object.

The movement comes from farm work, when bales were loaded onto carts. Today it is one of the highlight events of the Highland games.',
    regles_en = 'Each athlete has several attempts to get the bag over the bar.
The bar goes up after each successful round.
After several failures at the same height, the athlete is eliminated.
Whoever throws the bag the highest wins.',
    materiel_en = 'A pitchfork
A burlap bag filled with straw
Two posts and a bar',
    qualites_en = 'Leg and back power
Coordination
Throwing technique'
WHERE nom = 'Lancer de botte de paille';

UPDATE sport SET
    nom_en = 'Caber toss',
    accroche_en = 'Flipping a tree trunk several metres long, perfectly straight.',
    origine_en = 'Scotland, Highland games',
    joueurs_en = 'Individual',
    terrain_en = 'A grass field',
    contact_en = 'No',
    description_en = 'The athlete lifts a long trimmed tree trunk (the “caber”), holds it upright against their body, runs a few steps and then throws it so it flips over end to end.

Contrary to what you might think, the goal is not to throw it as far as possible: the trunk should land as straight as possible, like a clock hand pointing at twelve.',
    regles_en = 'The trunk must land on the end opposite to the one that was held.
The jury scores the direction of the fall: a perfect throw points to “twelve o''clock”.
Each athlete has several attempts.
A trunk that does not fully flip over is scored according to the angle reached.',
    materiel_en = 'A trunk about 5 to 6 m long, weighing several dozen kilos
The traditional kilt',
    qualites_en = 'Strength
Balance
Core strength
Precise technique'
WHERE nom = 'Lancer de tronc (Caber toss)';

UPDATE sport SET
    nom_en = 'Welly wanging',
    accroche_en = 'The javelin throw, rain boot version.',
    origine_en = 'Finland and United Kingdom (“welly wanging”)',
    joueurs_en = 'Individual',
    terrain_en = 'A grass throwing lane',
    contact_en = 'No',
    description_en = 'The idea is simple: throw a rubber boot as far as possible. Born at village fairs, this sport now has official competitions and even world championships.

Every thrower has their own technique: over the shoulder, spinning like a hammer throw, or one-handed forward. The shape of the boot makes its flight hard to control.',
    regles_en = 'You throw from behind a line, without crossing it.
The boot must land inside the throwing lane.
The distance is measured to where the boot first touches the ground.
Each thrower has several attempts, only the best one counts.',
    materiel_en = 'A regulation rubber boot
A measuring tape',
    qualites_en = 'Coordination
Arm power
Technique
Consistency'
WHERE nom = 'Lancer de bottes en caoutchouc';

UPDATE sport SET
    nom_en = 'Bare-hand Basque pelota',
    accroche_en = 'Hitting a hard ball against a wall, with no racket or glove.',
    origine_en = 'Basque Country (France and Spain)',
    joueurs_en = '1 against 1 or 2 against 2',
    terrain_en = 'A fronton (wall), outdoors or indoors',
    contact_en = 'No',
    description_en = 'The pelota is a small, very hard ball covered with leather. In the bare-hand version, players hit it against a wall with the palm of their hand, without any tool.

It is the most traditional form of Basque pelota. It requires toughened hands: players protect their fingers with tape, but the impacts still hurt.',
    regles_en = 'The ball must hit the wall above the marked line.
After the wall, it must not bounce more than once before being returned.
A fault gives the point to the opponent.
The game is played up to a number of points set in advance.',
    materiel_en = 'A leather pelota
Protective tape for the hands
A fronton',
    qualites_en = 'Reflexes
Hitting power
Endurance
Pain tolerance'
WHERE nom = 'Pelote basque à main nue';

UPDATE sport SET
    nom_en = 'Slackline / Highline',
    accroche_en = 'Walking on a tensioned strap, sometimes above the void.',
    origine_en = 'United States, late 1970s (Yosemite climbers)',
    joueurs_en = 'Individual',
    terrain_en = 'A strap stretched between two points (trees, cliffs)',
    contact_en = 'No',
    description_en = 'Slacklining means walking in balance on a flat, flexible strap stretched between two points. Unlike a tightrope walker''s wire, the strap moves and bounces under your feet.

Highlining is its extreme version: the strap is set up high, between two cliffs or two buildings. The walker is then attached to the strap with a leash for safety.',
    regles_en = 'In free practice, there is no official rule: you move forward, hold on, and try again.
On a highline, you are always connected to the strap with a harness and a leash.
In competitions (trickline), tricks are scored by a jury.
Trees used as anchors are always protected.',
    materiel_en = 'A strap
A tensioning system
Tree protectors
A harness and a leash (highline)',
    qualites_en = 'Balance
Focus
Core strength
Controlling fear'
WHERE nom = 'Slackline / Highline';

UPDATE sport SET
    nom_en = 'Parkour',
    accroche_en = 'The city becomes a playground: run, jump, climb.',
    origine_en = 'France (Lisses and Évry), late 1980s, with David Belle and the Yamakasi',
    joueurs_en = 'Individual or in a group',
    terrain_en = 'The city: walls, railings, rooftops, stairs',
    contact_en = 'No',
    description_en = 'Parkour means moving from one point to another as efficiently as possible, getting past the obstacles on the way: jumps, climbs, rolls, wall passes.

Born in the Paris suburbs, it became famous worldwide thanks to films and videos. It is as much a sport as a different way of looking at your surroundings.',
    regles_en = 'No referee in free practice: everyone progresses at their own pace.
Safety comes first: you progress step by step.
You respect the places and the people around you.
There are speed and style competitions, scored by judges.',
    materiel_en = 'Light shoes with good grip
Flexible clothing',
    qualites_en = 'Strength
Agility
Coordination
Self-confidence'
WHERE nom = 'Parkour';

UPDATE sport SET
    nom_en = 'Boat pétanque',
    accroche_en = 'Pétanque, but on a playing field that floats and moves.',
    origine_en = 'Paris, cruises on the Seine (concept launched in 2018)',
    joueurs_en = 'Teams of 1 to 3, like pétanque',
    terrain_en = 'The roof of a sailing boat',
    contact_en = 'No',
    description_en = 'The classic pétanque rules are used, but the playing area is set up on the roof of a moving boat. The movement of the water and the turns make every throw unpredictable.

It is mostly a festive activity, but it requires real skill: you have to adapt your throw to the rolling of the boat.',
    regles_en = 'The jack is thrown first, then each team tries to place its balls as close as possible to it.
At the end of each round, the closest team scores one point per ball closer than the opponent''s best ball.
You always throw from the circle, with your feet on the ground.
The first team to reach 13 points wins.',
    materiel_en = 'Boules and a jack
A throwing circle
A boat',
    qualites_en = 'Precision
Focus
Balance
Team spirit'
WHERE nom = 'Pétanque en bateau';

UPDATE sport SET
    nom_en = 'Extreme ironing',
    accroche_en = 'Ironing your clothes on top of a mountain… or underwater.',
    origine_en = 'United Kingdom (Leicester), 1997, by Phil Shaw',
    joueurs_en = 'Individual or in teams',
    terrain_en = 'Anywhere, the stranger the better',
    contact_en = 'No',
    description_en = 'Extreme ironing mixes an extreme sport (climbing, diving, skiing…) with a household chore: ironing clothes in an unlikely place.

The concept started as a joke, but it quickly spread around the world. Participants compete in imagination to find the craziest places to set up their ironing board.',
    regles_en = 'You bring a real ironing board, an iron and some laundry.
The laundry must actually be ironed on the spot.
A photo is used as proof of the feat.
The safety rules of the sport being practised always come first.',
    materiel_en = 'An ironing board
An iron
Some laundry
The equipment of the sport being practised',
    qualites_en = 'Endurance
Creativity
Composure
Sense of humour'
WHERE nom = 'Extreme ironing';

UPDATE sport SET
    nom_en = 'Underwater rugby',
    accroche_en = 'A rugby match in three dimensions, at the bottom of the pool.',
    origine_en = 'Germany (Cologne), 1961',
    joueurs_en = '6 per team in the water, plus substitutes',
    terrain_en = 'A pool 3.5 to 5 m deep, with a basket at the bottom on each side',
    contact_en = 'Yes',
    description_en = 'Underwater rugby is played entirely underwater, while holding your breath. The ball is filled with salt water: it sinks instead of floating, which allows play at the bottom of the pool.

Since you can attack from above, below or the sides, it is one of the few sports truly played in three dimensions. It should not be confused with underwater hockey, which is played with a stick and a puck.',
    regles_en = 'You score by placing the ball in the opposing basket, at the bottom of the pool.
The ball must never leave the water.
You can only tackle the player holding the ball.
Players regularly go up to breathe and are substituted during the match.',
    materiel_en = 'Fins, mask and snorkel
A cap with ear protectors
A ball filled with salt water
Two baskets',
    qualites_en = 'Breath-holding
Endurance
Game vision
Communicating without speaking'
WHERE nom = 'Rugby subaquatique';

UPDATE sport SET
    nom_en = 'Bed racing',
    accroche_en = 'Pushing a bed on wheels, with a passenger lying on it.',
    origine_en = 'United Kingdom (Knaresborough, since 1966) and village fairs',
    joueurs_en = 'A team of pushers and one passenger',
    terrain_en = 'The streets of the town, sometimes with a river crossing',
    contact_en = 'No',
    description_en = 'Each team builds or decorates a bed mounted on wheels. One team member lies on it while the others push it as fast as possible through the town.

The race mixes real competition and a big party: teams are often in costume, and the crowd comes as much to laugh as to see who wins.',
    regles_en = 'The passenger must stay on the bed for the whole race.
The whole bed must cross the finish line, with its passenger.
The bed must not have an engine: only the pushers'' strength counts.
A prize often rewards the best costume.',
    materiel_en = 'A bed on wheels
Helmets
Costumes',
    qualites_en = 'Speed
Team coordination
Endurance
Creativity'
WHERE nom = 'Course de lits';

UPDATE sport SET
    nom_en = 'Cheese rolling',
    accroche_en = 'Racing down a very steep hill to catch a wheel of cheese.',
    origine_en = 'England, Cooper''s Hill (Gloucestershire), an old tradition',
    joueurs_en = 'Several dozen runners per race',
    terrain_en = 'An extremely steep hill',
    contact_en = 'No, but falls are frequent',
    description_en = 'A wheel of cheese (a Double Gloucester weighing a few kilos) is released from the top of the hill. A second later, the runners chase after it.

The slope is so steep that almost nobody stays on their feet: you run, fall and roll. The cheese is too fast to be caught, so the first runner to reach the bottom wins.',
    regles_en = 'The start is given right after the cheese is released.
The first to cross the line at the bottom of the hill wins.
The winner takes the wheel of cheese home.
You do not have to stay on your feet.',
    materiel_en = 'A wheel of Double Gloucester
A hill
First-aid volunteers',
    qualites_en = 'Courage
Speed
Flexibility
Resistance to impacts'
WHERE nom = 'Course de fromages (Cheese rolling)';

UPDATE sport SET
    nom_en = 'Toilet bowl racing',
    accroche_en = 'Soapbox cars built around a real toilet bowl.',
    origine_en = 'United States, neighbourhood festivals (e.g. Hampdenfest in Baltimore)',
    joueurs_en = 'One driver per vehicle',
    terrain_en = 'A sloping street',
    contact_en = 'No',
    description_en = 'Participants build a small vehicle without an engine whose seat is… a toilet bowl. They then race down a sloping street, powered only by gravity.

As in soapbox racing, you need a well-built vehicle and a driver who knows how to take corners. The decoration also matters to the crowd.',
    regles_en = 'No engine is allowed: only the slope moves the vehicle.
The vehicle must include a real toilet bowl.
Races are run in heats, the fastest wins.
A helmet is mandatory.',
    materiel_en = 'A toilet bowl
A wheeled chassis with brakes
A helmet',
    qualites_en = 'Creativity
DIY skills
Driving
Sense of humour'
WHERE nom = 'Course de cuvettes de WC';

UPDATE sport SET
    nom_en = 'Timbersports',
    accroche_en = 'Axes and saws against the clock: the lumberjacks'' sport.',
    origine_en = 'Lumberjack competitions in Australia, New Zealand and North America; STIHL TIMBERSPORTS series since 1985',
    joueurs_en = 'Individual or team relay',
    terrain_en = 'A stage with logs',
    contact_en = 'No',
    description_en = 'Athletes must cut through logs as fast as possible, with an axe or a saw. Each event often lasts less than a minute.

The sport comes from the work of lumberjacks, who compared their speed. Today it has world championships, broadcast on television.',
    regles_en = 'The series includes six disciplines, with axe, saw and chainsaw.
Each event is timed: the fastest wins.
The cut must stay between the marks drawn on the wood, otherwise there is a penalty.
Protective gear is mandatory.',
    materiel_en = 'Competition axes
Saws and chainsaws
Logs
Protective gear',
    qualites_en = 'Strength
Precision
Explosive power
Tool control'
WHERE nom = 'Course de bûcherons (Timbersports)';

UPDATE sport SET
    nom_en = 'Dragon boat racing',
    accroche_en = 'Twenty paddlers, a drum and a dragon-shaped boat.',
    origine_en = 'China, more than 2000 years ago (Dragon Boat Festival)',
    joueurs_en = '20 paddlers, a drummer and a steerer',
    terrain_en = 'A stretch of water, races often over 200 or 500 m',
    contact_en = 'No',
    description_en = 'Dragon boat races are held on long boats decorated with a dragon''s head and tail. The paddlers sit in pairs and must paddle exactly at the same time.

At the front, a drummer sets the pace; at the back, a steerer guides the boat. It is the ultimate team sport: a single paddler out of sync slows down the whole boat.',
    regles_en = 'The start is given with the boats stationary, on a line.
Each boat stays in its lane.
The finish is taken when the bow of the boat crosses the line.
All team members must finish the race on board.',
    materiel_en = 'A dragon boat
Paddles
A drum
Life jackets',
    qualites_en = 'Synchronisation
Power
Endurance
Team spirit'
WHERE nom = 'Course de dragon boat';

UPDATE sport SET
    nom_en = 'Ultimate frisbee',
    accroche_en = 'A team sport with a disc, and no referee.',
    origine_en = 'United States, 1968 (Maplewood high school, New Jersey)',
    joueurs_en = '7 against 7',
    terrain_en = 'About 100 × 37 m, with an end zone on each side',
    contact_en = 'No',
    description_en = 'Ultimate mixes elements of American football, basketball and netball, but with a disc. To score, you have to catch the disc in the opposing end zone.

Its special feature: there is no referee, even in competition. Players settle fouls themselves thanks to the “spirit of the game”, a rule of respect and fair play.',
    regles_en = 'You cannot run with the disc: you must stop and pass.
The thrower has 10 seconds to throw.
If the disc is dropped or intercepted, the other team takes possession.
Players referee themselves.',
    materiel_en = 'A 175 g disc
Cones to mark the field',
    qualites_en = 'Speed
Precision
Reading the game
Fair play'
WHERE nom = 'Ultimate frisbee';

UPDATE sport SET
    nom_en = 'Bossaball',
    accroche_en = 'Volleyball on a trampoline, with your feet, to music.',
    origine_en = 'Spain, 2005, invented by Belgian Filip Eyckmans',
    joueurs_en = '4 or 5 per team',
    terrain_en = 'An inflatable court with a trampoline on each side of the net',
    contact_en = 'No',
    description_en = 'Bossaball mixes volleyball, football, gymnastics and capoeira. The court is fully inflatable, and a trampoline in the middle of each side allows spectacular jumps.

You can play the ball with your hands as in volleyball, but also with your feet and head. Matches are often played to music, which creates a party atmosphere.',
    regles_en = 'The ball must go over the net and land in the opposing half.
You can touch the ball with your whole body.
A ball that lands on the opposing trampoline scores more points.
The number of touches per team is limited.',
    materiel_en = 'An inflatable court with trampolines
A ball
A net',
    qualites_en = 'Jumping power
Acrobatics
Coordination
Teamwork'
WHERE nom = 'Bossaball';

UPDATE sport SET
    nom_en = 'Sepak takraw',
    accroche_en = 'Volleyball played with the feet and overhead kicks.',
    origine_en = 'Southeast Asia (Malaysia, Thailand)',
    joueurs_en = '3 against 3',
    terrain_en = 'The size of a badminton court, with a net about 1.5 m high',
    contact_en = 'No',
    description_en = 'Sepak takraw looks like volleyball, but you are not allowed to use your hands. Players hit a small woven ball with their feet, knees, chest and head.

To spike, players jump and kick the ball over their head with their foot, in an acrobatic bicycle kick. It is one of the most spectacular sports in Asia.',
    regles_en = 'Touching the ball with hands and arms is forbidden.
Each team has a maximum of 3 touches to return the ball.
The serve is done with the foot, from a circle.
Sets are played to 21 points.',
    materiel_en = 'A rattan or woven plastic ball
A net',
    qualites_en = 'Flexibility
Acrobatics
Jumping power
Foot precision'
WHERE nom = 'Sepak takraw';

UPDATE sport SET
    nom_en = 'Kin-Ball',
    accroche_en = 'Three teams and a giant ball 1.22 m in diameter.',
    origine_en = 'Quebec (Canada), 1986, by Mario Demers',
    joueurs_en = '3 teams of 4',
    terrain_en = 'A gym',
    contact_en = 'No',
    description_en = 'Kin-Ball is played with a giant but very light ball, and above all with three teams at the same time, which makes it unique.

The team with the ball hits it and calls another team, which must catch it before it touches the ground. Everyone takes part: it is a sport designed around cooperation.',
    regles_en = 'Before hitting, the team calls “Omnikin” followed by the colour of an opposing team.
The called team must catch the ball before it touches the ground.
If it fails, the other two teams score a point.
All players of the hitting team must touch the ball.',
    materiel_en = 'A 1.22 m ball
Bibs in three colours',
    qualites_en = 'Cooperation
Reactivity
Coordination
Communication'
WHERE nom = 'Kin-Ball';

UPDATE sport SET
    nom_en = 'Jorkyball',
    accroche_en = 'Two-on-two football, inside a glass cage.',
    origine_en = 'France, late 1980s',
    joueurs_en = '2 against 2',
    terrain_en = 'A cage of about 10 × 5 m, surrounded by glass and nets',
    contact_en = 'Limited',
    description_en = 'Jorkyball is a small-sided football game, played two against two in a small enclosed cage. The ball bounces off the walls and never leaves the court.

The game is very fast: you need reflexes, good ball skills and perfect understanding with your teammate.',
    regles_en = 'Each team has two players, with no dedicated goalkeeper.
Bounces off the walls are allowed and are part of the game.
You score by sending the ball into the small opposing goal.
Matches are played in several short sets.',
    materiel_en = 'A football
A jorkyball cage
Indoor shoes',
    qualites_en = 'Technique
Reflexes
Teamwork in pairs
Endurance'
WHERE nom = 'Jorkyball';

