-- Traduction anglaise des données (sports et catégories)
-- À exécuter dans phpMyAdmin APRÈS script.sql (en local, puis sur Infomaniak).
-- Le français reste dans les colonnes d'origine ; l'anglais va dans les colonnes _en.

ALTER TABLE categorie
    ADD COLUMN nom_en         VARCHAR(100),
    ADD COLUMN description_en TEXT;

ALTER TABLE sport
    ADD COLUMN nom_en         VARCHAR(100),
    ADD COLUMN accroche_en    VARCHAR(255),
    ADD COLUMN origine_en     VARCHAR(255),
    ADD COLUMN joueurs_en     VARCHAR(255),
    ADD COLUMN terrain_en     VARCHAR(255),
    ADD COLUMN contact_en     VARCHAR(255),
    ADD COLUMN description_en TEXT,
    ADD COLUMN regles_en      TEXT,
    ADD COLUMN materiel_en    TEXT,
    ADD COLUMN qualites_en    TEXT;

-- Catégories
UPDATE categorie SET nom_en = '“Video games in real life”', description_en = 'Sports that bring the world of a game, a film or a book to real-life scale. They have the fun, quirky feel of a video game, but with real physical effort.' WHERE id_categorie = 1;
UPDATE categorie SET nom_en = '“Weird object” sports', description_en = 'Disciplines built around an unlikely object (a wooden horse, a tree trunk, a rubber boot). The idea is simple, but technique and strength matter more than you would think.' WHERE id_categorie = 2;
UPDATE categorie SET nom_en = '“Extreme but little-known” sports', description_en = 'Activities that play with balance, heights, water or the city, somewhere between risk-taking and technical mastery.' WHERE id_categorie = 3;
UPDATE categorie SET nom_en = 'Unusual “races”', description_en = 'Races where the classic sprint is replaced by an object or an absurd challenge, in a festive but competitive atmosphere.' WHERE id_categorie = 4;
UPDATE categorie SET nom_en = 'Combined sports', description_en = 'Mixes of several existing sports or rules, like volleyball on a trampoline or football with a giant ball. They rely on coordination, teamwork and showmanship.' WHERE id_categorie = 5;

-- Sports
UPDATE sport SET
    nom_en = 'Quidditch (Quadball)',
    accroche_en = 'The sport born from the Harry Potter saga, played with a broom between your legs.',
    origine_en = 'United States, 2005 (Middlebury College, Vermont)',
    joueurs_en = '7 per team on the pitch',
    terrain_en = 'An oval of about 55 × 33 m, with 3 hoops at each end',
    contact_en = 'Yes, regulated tackles',
    description_en = 'Quadball is the real-life version of the Quidditch imagined in Harry Potter. Players run with a broom (a simple pipe) held between their legs, which forces them to play one-handed and makes every move harder than it looks.

It is a mix of rugby, handball and dodgeball: players pass a ball, shoot through hoops and dodge projectiles. It is played in mixed teams, with rules that promote gender equality.',
    regles_en = 'The quaffle (a slightly deflated volleyball) is scored through one of the three opposing hoops: 10 points.
Three dodgeballs, the bludgers, are used to knock opponents out of play. A player who is hit must go back and touch their own hoops before rejoining the game.
The snitch is a neutral player dressed in yellow, with a ball attached to their back. Catching it earns a big points bonus and ends the match.
The broom must stay between the legs throughout the play.',
    materiel_en = 'A broom (PVC pipe)
A quaffle and three bludgers
Six fixed hoops
A jersey and a mouthguard are recommended',
    qualites_en = 'Endurance and speed
One-handed coordination
Tactical sense
Team communication'
WHERE id_sport = 1;

UPDATE sport SET
    nom_en = 'Bubble football',
    accroche_en = 'Football played inside a big inflatable bubble.',
    origine_en = 'Norway, early 2010s',
    joueurs_en = 'Usually 5 against 5',
    terrain_en = 'A small football or futsal pitch',
    contact_en = 'Yes, that is the whole point',
    description_en = 'Each player wears a transparent inflatable bubble that covers the upper body and head; only the legs stick out. The goal is the same as in football: score in the opposing goal.

The difference is that you can charge into opponents without getting hurt. Collisions make players bounce and roll on the ground, turning every match into a show. Games are short, because running in a bubble is exhausting.',
    regles_en = 'Goals are scored as in football, with the feet.
Charges are allowed, but not from behind or on a player already on the ground.
Hands stay inside the bubble: you never touch the ball with your hands.
Matches are played in periods of a few minutes, with plenty of breaks.',
    materiel_en = 'One inflatable bubble per player
A football
Two small goals
Sports shoes',
    qualites_en = 'Balance
Endurance
Courage in contact
Sense of humour'
WHERE id_sport = 2;

UPDATE sport SET
    nom_en = 'Chessboxing',
    accroche_en = 'One round of chess, one round of boxing: brains and fists.',
    origine_en = 'Germany (Berlin), 2003, based on Enki Bilal''s comic “Froid Équateur”',
    joueurs_en = '1 against 1',
    terrain_en = 'A boxing ring with a chess table',
    contact_en = 'Yes, during the boxing rounds',
    description_en = 'Chessboxing alternates rounds of chess and rounds of boxing. The idea comes from a comic by Enki Bilal, before it was turned into a real sport by the Dutch artist Iepe Rubingh.

The whole challenge is to think calmly about a chess game just after taking punches, with your heart still racing. You can win by checkmate as well as by knockout.',
    regles_en = 'The match alternates rounds, starting with chess (up to 11 rounds in total).
You win by checkmate, knockout, retirement or if the opponent runs out of time at chess.
During chess rounds, players wear noise-cancelling headphones so they cannot hear the crowd.
If nobody wins, the judges decide the winner.',
    materiel_en = 'A boxing ring
Gloves and a mouthguard
A chessboard and a clock
Noise-cancelling headphones',
    qualites_en = 'Concentration
Endurance
Stress management
A good level in both chess and boxing'
WHERE id_sport = 3;

UPDATE sport SET
    nom_en = 'Hobby horsing',
    accroche_en = 'Horse riding without a horse, with a hobby horse and lots of style.',
    origine_en = 'Finland, 2000s (first national championships in 2012)',
    joueurs_en = 'Individual',
    terrain_en = 'An obstacle course, indoors or outdoors',
    contact_en = 'No',
    description_en = 'Hobby horsing takes the events of horse riding, but the horse is replaced by a hobby horse: a fabric horse head fixed to the end of a stick.

Riders jump obstacles and perform dressage figures while imitating the horse''s gaits (walk, trot, gallop). Many make their own horse, which is also part of the fun.',
    regles_en = 'The horse must stay between the legs throughout the course.
In show jumping, every knocked-down bar or refusal gives penalties.
In dressage, the jury scores the precision, rhythm and elegance of the movements.
The fastest and cleanest round wins.',
    materiel_en = 'A hobby horse
Adjustable obstacles
Riding clothes (optional)',
    qualites_en = 'Spring and flexibility
Sense of rhythm
Endurance
Creativity'
WHERE id_sport = 4;

UPDATE sport SET
    nom_en = 'Sheaf toss',
    accroche_en = 'Throwing a bag of straw as high as possible with a pitchfork.',
    origine_en = 'Scotland, Highland games and farm fairs (“sheaf toss”)',
    joueurs_en = 'Individual',
    terrain_en = 'Two posts and an adjustable horizontal bar',
    contact_en = 'No',
    description_en = 'Using a pitchfork, the athlete must throw a burlap sack filled with straw over a bar set up high, a bit like the high jump but with an object.

The movement comes from farm work, when bales were loaded onto carts. Today it is one of the flagship events of the Highland games.',
    regles_en = 'Each athlete has several attempts to get the sack over the bar.
The bar goes up after each successful round.
After several failures at the same height, the athlete is eliminated.
Whoever throws the sack the highest wins.',
    materiel_en = 'A pitchfork
A burlap sack filled with straw
Two posts and a bar',
    qualites_en = 'Leg and back power
Coordination
Throwing technique'
WHERE id_sport = 5;

UPDATE sport SET
    nom_en = 'Caber toss',
    accroche_en = 'Flipping a tree trunk several metres long, as straight as possible.',
    origine_en = 'Scotland, Highland games',
    joueurs_en = 'Individual',
    terrain_en = 'A grass field',
    contact_en = 'No',
    description_en = 'The athlete lifts a long trimmed tree trunk (the “caber”), holds it upright against their body, runs a few steps and then throws it so that it flips over.

Contrary to what you might think, the aim is not to throw it as far as possible: the trunk should land as straight as possible, like the hand of a clock pointing at twelve.',
    regles_en = 'The trunk must land on the end opposite the one that was held.
The jury scores the direction of the fall: a perfect throw points to “twelve o''clock”.
Each athlete has several attempts.
A trunk that does not fully flip is scored according to the angle reached.',
    materiel_en = 'A trunk of about 5 to 6 m, weighing several dozen kilos
The traditional kilt',
    qualites_en = 'Strength
Balance
Core stability
Precise technique'
WHERE id_sport = 6;

UPDATE sport SET
    nom_en = 'Welly throwing',
    accroche_en = 'The javelin throw, rain-boot edition.',
    origine_en = 'Finland and the United Kingdom (“welly wanging”)',
    joueurs_en = 'Individual',
    terrain_en = 'A grass throwing lane',
    contact_en = 'No',
    description_en = 'The idea is simple: throw a rubber boot as far as possible. Born at village fairs, this sport now has official competitions and even world championships.

Each thrower has their own technique: over the shoulder, spinning like a hammer thrower, or one-handed straight ahead. The shape of the boot makes its flight hard to control.',
    regles_en = 'You throw from behind a line, without crossing it.
The boot must land inside the throwing lane.
The distance is measured to the point where the boot first touches the ground.
Each thrower has several attempts; only the best one counts.',
    materiel_en = 'A regulation rubber boot
A tape measure',
    qualites_en = 'Coordination
Arm power
Technique
Consistency'
WHERE id_sport = 7;

UPDATE sport SET
    nom_en = 'Bare-hand Basque pelota',
    accroche_en = 'Hitting a hard ball against a wall, with no racket or glove.',
    origine_en = 'Basque Country (France and Spain)',
    joueurs_en = '1 against 1 or 2 against 2',
    terrain_en = 'A fronton (wall), outdoors or indoors',
    contact_en = 'No',
    description_en = 'The pelota is a small, very hard ball covered in leather. In the bare-hand version, players hit it against a wall with the palm of their hand, without any tool.

It is the most traditional form of Basque pelota. It requires toughened hands: players protect their fingers with tape, but the impacts remain painful.',
    regles_en = 'The ball must hit the wall above the marked line.
After hitting the wall, it may not bounce more than once on the ground before being returned.
A fault gives the point to the opponent.
The game is played to a number of points set in advance.',
    materiel_en = 'A leather pelota
Protective tape for the hands
A fronton',
    qualites_en = 'Reflexes
Hitting power
Endurance
Pain tolerance'
WHERE id_sport = 8;

UPDATE sport SET
    nom_en = 'Slackline / Highline',
    accroche_en = 'Walking on a tensioned strap, sometimes high above the ground.',
    origine_en = 'United States, late 1970s (Yosemite climbers)',
    joueurs_en = 'Individual',
    terrain_en = 'A strap tensioned between two points (trees, cliffs)',
    contact_en = 'No',
    description_en = 'Slacklining means walking and balancing on a flat, flexible strap tensioned between two points. Unlike a tightrope walker''s rope, the strap moves and bounces under your feet.

Highlining is its extreme version: the strap is set up high, between two cliffs or two buildings. The walker is then attached to the line with a leash for safety.',
    regles_en = 'In free practice there is no official rule: you walk, you hold on, you try again.
On a highline, you are always attached to the strap with a harness and a leash.
In competitions (trickline), tricks are scored by a jury.
The trees used as anchors are always protected.',
    materiel_en = 'A strap
A tensioning system
Tree protectors
A harness and a leash (highline)',
    qualites_en = 'Balance
Concentration
Core stability
Control of fear'
WHERE id_sport = 9;

UPDATE sport SET
    nom_en = 'Parkour',
    accroche_en = 'The city becomes a playground: run, jump, climb.',
    origine_en = 'France (Lisses and Évry), late 1980s, with David Belle and the Yamakasi',
    joueurs_en = 'Individual or in a group',
    terrain_en = 'The city: walls, railings, rooftops, stairs',
    contact_en = 'No',
    description_en = 'Parkour means moving from one point to another as efficiently as possible, getting past the obstacles in the way: jumps, climbs, rolls, wall passes.

Born in the suburbs of Paris, it became known worldwide through films and videos. It is as much a sport as a different way of looking at your surroundings.',
    regles_en = 'No referee in free practice: everyone moves at their own pace.
Safety comes first: you progress step by step.
You respect the places and the people around you.
There are speed and style competitions, scored by judges.',
    materiel_en = 'Light shoes with good grip
Comfortable, flexible clothing',
    qualites_en = 'Strength
Agility
Coordination
Self-confidence'
WHERE id_sport = 10;

UPDATE sport SET
    nom_en = 'Boat pétanque',
    accroche_en = 'Pétanque, but on a playing surface that floats and moves.',
    origine_en = 'Paris, cruises on the Seine (concept launched in 2018)',
    joueurs_en = 'Teams of 1 to 3, as in pétanque',
    terrain_en = 'The roof of a sailing boat',
    contact_en = 'No',
    description_en = 'The classic rules of pétanque apply, but the playing area is set up on the roof of a moving boat. The movement of the water and the turns make every throw unpredictable.

It is above all a festive activity, but it requires real skill: you have to adapt your throw to the rolling of the boat.',
    regles_en = 'The jack is thrown first, then each team tries to place its balls as close to it as possible.
At the end of each end, the closest team scores one point for each ball closer than the opponents'' best ball.
You always throw from the circle, with your feet on the ground.
The first team to reach 13 points wins.',
    materiel_en = 'Boules and a jack
A throwing circle
A boat',
    qualites_en = 'Precision
Concentration
Balance
Team spirit'
WHERE id_sport = 11;

UPDATE sport SET
    nom_en = 'Extreme ironing',
    accroche_en = 'Ironing your laundry on top of a mountain… or underwater.',
    origine_en = 'United Kingdom (Leicester), 1997, by Phil Shaw',
    joueurs_en = 'Individual or in a team',
    terrain_en = 'Anywhere; the more unusual, the better',
    contact_en = 'No',
    description_en = 'Extreme ironing combines an extreme sport (climbing, diving, skiing…) with a household chore: ironing clothes in an unlikely place.

The concept started as a joke, but it quickly spread around the world. Participants compete in imagination to find the craziest places to set up their ironing board.',
    regles_en = 'You bring a real ironing board, an iron and some laundry.
The laundry must actually be ironed on the spot.
A photo serves as proof of the feat.
The safety rules of the sport being practised always come first.',
    materiel_en = 'An ironing board
An iron
Some laundry
The equipment for the sport being practised',
    qualites_en = 'Endurance
Creativity
Composure
Sense of humour'
WHERE id_sport = 12;

UPDATE sport SET
    nom_en = 'Underwater rugby',
    accroche_en = 'A three-dimensional rugby match at the bottom of the pool.',
    origine_en = 'Germany (Cologne), 1961',
    joueurs_en = '6 per team in the water, with substitutes',
    terrain_en = 'A pool 3.5 to 5 m deep, with a basket at the bottom on each side',
    contact_en = 'Yes',
    description_en = 'Underwater rugby is played entirely underwater, while holding your breath. The ball is filled with salt water: it sinks instead of floating, so the game can be played at the bottom of the pool.

Since you can attack from above, below or the sides, it is one of the few sports truly played in three dimensions. It should not be confused with underwater hockey, which is played with a stick and a puck.',
    regles_en = 'You score by putting the ball into the opposing basket, at the bottom of the pool.
The ball must never leave the water.
You may only tackle the player holding the ball.
Players regularly go up to breathe and are substituted during the match.',
    materiel_en = 'Fins, mask and snorkel
A cap with ear protectors
A ball filled with salt water
Two baskets',
    qualites_en = 'Breath-holding
Endurance
Game vision
Communicating without speaking'
WHERE id_sport = 13;

UPDATE sport SET
    nom_en = 'Bed racing',
    accroche_en = 'Pushing a bed on wheels, with a passenger lying on it.',
    origine_en = 'United Kingdom (Knaresborough, since 1966) and village fairs',
    joueurs_en = 'A team of pushers and one passenger',
    terrain_en = 'The streets of the town, sometimes with a stretch through water',
    contact_en = 'No',
    description_en = 'Each team builds or decorates a bed on wheels. One team member lies on it while the others push it through the town as fast as possible.

The race mixes real competition with a big party: teams are often in fancy dress, and the crowd comes as much to laugh as to see who wins.',
    regles_en = 'The passenger must stay on the bed for the whole race.
The bed must cross the finish line in one piece, with its passenger.
The bed must not have an engine: only the pushers'' strength counts.
A prize often rewards the best costume.',
    materiel_en = 'A bed on wheels
Helmets
Costumes',
    qualites_en = 'Speed
Team coordination
Endurance
Creativity'
WHERE id_sport = 14;

UPDATE sport SET
    nom_en = 'Cheese rolling',
    accroche_en = 'Running down a very steep hill to catch a wheel of cheese.',
    origine_en = 'England, Cooper''s Hill (Gloucestershire), an old tradition',
    joueurs_en = 'Several dozen runners per race',
    terrain_en = 'An extremely steep hill',
    contact_en = 'No, but falls are frequent',
    description_en = 'A wheel of cheese (a Double Gloucester weighing a few kilos) is released from the top of the hill. A second later, the runners chase after it.

The slope is so steep that almost nobody stays on their feet: you run, you fall, you roll. The cheese goes too fast to be caught, so the first runner to reach the bottom wins.',
    regles_en = 'The start is given just after the cheese is released.
The first person to cross the line at the bottom of the hill wins.
The winner takes the wheel of cheese home.
You do not have to stay on your feet.',
    materiel_en = 'A wheel of Double Gloucester
A hill
First-aid teams',
    qualites_en = 'Courage
Speed
Flexibility
Resistance to knocks'
WHERE id_sport = 15;

UPDATE sport SET
    nom_en = 'Toilet racing',
    accroche_en = 'Soapbox cars built around a real toilet bowl.',
    origine_en = 'United States, neighbourhood festivals (e.g. Hampdenfest in Baltimore)',
    joueurs_en = 'One driver per vehicle',
    terrain_en = 'A sloping street',
    contact_en = 'No',
    description_en = 'Participants build a small engine-less vehicle whose seat is… a toilet bowl. They then race down a sloping street using gravity alone.

As in soapbox racing, you need a well-built vehicle and a driver who knows how to take the bends. The decoration also counts for the crowd.',
    regles_en = 'No engine is allowed: only the slope moves the vehicle.
The vehicle must include a real toilet bowl.
Races are run in heats; the fastest wins.
A helmet is mandatory.',
    materiel_en = 'A toilet bowl
A wheeled chassis with brakes
A helmet',
    qualites_en = 'Creativity
DIY skills
Driving
Sense of humour'
WHERE id_sport = 16;

UPDATE sport SET
    nom_en = 'Lumberjack racing (Timbersports)',
    accroche_en = 'Axes and saws against the clock: the lumberjacks'' sport.',
    origine_en = 'Lumberjack competitions in Australia, New Zealand and North America; STIHL TIMBERSPORTS series since 1985',
    joueurs_en = 'Individual or team relay',
    terrain_en = 'A stage with logs',
    contact_en = 'No',
    description_en = 'Athletes must cut through logs as fast as possible, with an axe or a saw. Each event often lasts less than a minute.

The sport comes from the work of lumberjacks, who compared their speed. Today it has world championships broadcast on television.',
    regles_en = 'The series has six disciplines, with the axe, the saw and the chainsaw.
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
Mastery of tools'
WHERE id_sport = 17;

UPDATE sport SET
    nom_en = 'Dragon boat racing',
    accroche_en = 'Twenty paddlers, a drum and a dragon-shaped boat.',
    origine_en = 'China, more than 2,000 years ago (Dragon Boat Festival)',
    joueurs_en = '20 paddlers, a drummer and a steerer',
    terrain_en = 'A stretch of water, races often over 200 or 500 m',
    contact_en = 'No',
    description_en = 'Dragon boat racing takes place in long boats decorated with a dragon''s head and tail. The paddlers sit in pairs and must paddle in perfect time.

At the front, a drummer sets the pace on a drum; at the back, a steerer guides the boat. It is the ultimate team sport: a single paddler out of time slows down the whole boat.',
    regles_en = 'The start is given with the boats stationary, on a line.
Each boat stays in its lane.
The finish is taken when the front of the boat crosses the line.
All team members must finish the race on board.',
    materiel_en = 'A dragon boat
Paddles
A drum
Life jackets',
    qualites_en = 'Synchronisation
Power
Endurance
Team spirit'
WHERE id_sport = 18;

UPDATE sport SET
    nom_en = 'Ultimate frisbee',
    accroche_en = 'A team sport with a disc, and without a referee.',
    origine_en = 'United States, 1968 (Maplewood high school, New Jersey)',
    joueurs_en = '7 against 7',
    terrain_en = 'About 100 × 37 m, with an end zone at each end',
    contact_en = 'No',
    description_en = 'Ultimate mixes elements of American football, basketball and netball, but with a disc. To score, you must catch the disc in the opposing end zone.

Its special feature: there is no referee, even in competitions. Players settle fouls themselves thanks to the “spirit of the game”, a rule of respect and fair play.',
    regles_en = 'You cannot run with the disc: you must stop and pass.
The thrower has 10 seconds to throw.
If the disc is dropped or intercepted, the other team takes possession.
Players referee themselves.',
    materiel_en = 'A 175 g disc
Cones to mark out the field',
    qualites_en = 'Speed
Precision
Reading the game
Fair play'
WHERE id_sport = 19;

UPDATE sport SET
    nom_en = 'Bossaball',
    accroche_en = 'Volleyball on a trampoline, with your feet, to music.',
    origine_en = 'Spain, 2005, invented by the Belgian Filip Eyckmans',
    joueurs_en = '4 or 5 per team',
    terrain_en = 'An inflatable court with a trampoline on each side of the net',
    contact_en = 'No',
    description_en = 'Bossaball mixes volleyball, football, gymnastics and capoeira. The court is entirely inflatable, and a trampoline in the middle of each half allows spectacular jumps.

You can play the ball with your hands as in volleyball, but also with your feet and head. Matches are often played to music, which creates a party atmosphere.',
    regles_en = 'The ball must go over the net and land in the opposing half.
You may touch the ball with any part of the body.
A ball that lands on the opposing trampoline scores more points.
The number of touches per team is limited.',
    materiel_en = 'An inflatable court with trampolines
A ball
A net',
    qualites_en = 'Jumping ability
Acrobatics
Coordination
Teamwork'
WHERE id_sport = 20;

UPDATE sport SET
    nom_en = 'Sepak takraw',
    accroche_en = 'Volleyball played with the feet and bicycle kicks.',
    origine_en = 'Southeast Asia (Malaysia, Thailand)',
    joueurs_en = '3 against 3',
    terrain_en = 'The size of a badminton court, with a net about 1.5 m high',
    contact_en = 'No',
    description_en = 'Sepak takraw looks like volleyball, but you are not allowed to use your hands. Players hit a small woven ball with their feet, knees, chest and head.

To spike, players jump and kick the ball over their head with their foot, in an acrobatic bicycle kick. It is one of the most spectacular sports in Asia.',
    regles_en = 'Touching the ball with the hands or arms is forbidden.
Each team has at most 3 touches to send the ball back.
The serve is made with the foot, from a circle.
Sets are played to 21 points.',
    materiel_en = 'A rattan or woven plastic ball
A net',
    qualites_en = 'Flexibility
Acrobatics
Jumping ability
Foot precision'
WHERE id_sport = 21;

UPDATE sport SET
    nom_en = 'Kin-Ball',
    accroche_en = 'Three teams and a giant ball 1.22 m in diameter.',
    origine_en = 'Quebec (Canada), 1986, by Mario Demers',
    joueurs_en = '3 teams of 4',
    terrain_en = 'A gym',
    contact_en = 'No',
    description_en = 'Kin-Ball is played with a giant but very light ball, and above all with three teams at the same time, which makes it unique.

The team with the ball hits it and names another team, which must catch it before it touches the ground. Everyone takes part: it is a sport designed for cooperation.',
    regles_en = 'Before hitting, the team calls out “Omnikin” followed by the colour of an opposing team.
The named team must catch the ball before it touches the ground.
If it fails, the other two teams score a point.
All players of the hitting team must touch the ball.',
    materiel_en = 'A 1.22 m ball
Bibs in three colours',
    qualites_en = 'Cooperation
Responsiveness
Coordination
Communication'
WHERE id_sport = 22;

UPDATE sport SET
    nom_en = 'Jorkyball',
    accroche_en = 'Two-a-side football in a glass cage.',
    origine_en = 'France, late 1980s',
    joueurs_en = '2 against 2',
    terrain_en = 'A cage of about 10 × 5 m, surrounded by glass and nets',
    contact_en = 'Limited',
    description_en = 'Jorkyball is small-format football, played two against two in a small enclosed cage. The ball bounces off the walls and never leaves the pitch.

The game is very fast: you need reflexes, good ball skills and perfect understanding with your teammate.',
    regles_en = 'Each team has two players, with no designated goalkeeper.
Rebounds off the walls are allowed and are part of the game.
You score by sending the ball into the small opposing goal.
Matches are played in several short sets.',
    materiel_en = 'A football
A jorkyball cage
Indoor shoes',
    qualites_en = 'Technique
Reflexes
Two-player understanding
Endurance'
WHERE id_sport = 23;
