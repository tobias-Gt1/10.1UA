-- ---------------------------------------------------------------
-- Ontmoet de Oudegracht – startinhoud
-- Teksten: bronmateriaal van Het Utrechts Archief (Ellen Blom).
-- Engelse vertalingen: projectteam.
-- ---------------------------------------------------------------
SET NAMES utf8mb4;

-- Eerste beheerder. Wachtwoord: Oudegracht1929!  (moet bij eerste login worden gewijzigd)
INSERT INTO users (username, display_name, password_hash, role, must_change_password) VALUES
('beheerder', 'Beheerder Het Utrechts Archief', '$2y$10$3xNk.6DrHSjaTswlZy/7EOxVIqG.lAejDZECgj6qO8jo3j/teMh3W', 'beheerder', 1);

INSERT INTO settings (setting_key, setting_value) VALUES
('site_title_nl', 'Ontmoet de Oudegracht'),
('site_title_en', 'Meet the Oudegracht'),
('site_subtitle_nl', 'Vaar mee door de Oudegracht van 1929'),
('site_subtitle_en', 'Sail along the Oudegracht of 1929'),
('intro_title_nl', 'Vaar mee door 1929!'),
('intro_title_en', 'Sail through 1929!'),
('intro_text_nl', 'In 1929 voer een filmploeg met een bootje over de Oudegracht. Vaar mee van de Gaardbrug naar het stadhuis! Op de kaart zie je waar de boot is. Bij bruggen en werven vertellen we wat je ziet, met beelden uit de collectie van Het Utrechts Archief.'),
('intro_text_en', 'In 1929 a film crew sailed along the Oudegracht in a small boat. Join them from the Gaardbrug to the city hall! The map shows where the boat is. At bridges and wharves we tell you what you see, with images from the collection of Het Utrechts Archief.'),
('colofon_text_nl', 'Het Utrechts Archief is hét geheugen van de stad en provincie Utrecht. Wij verzamelen, bewaren en ontsluiten bronnen over de Utrechtse geschiedenis, zodat die voor iedereen beschikbaar zijn. Bezoek onze tentoonstelling aan de Hamburgerstraat 28 in Utrecht of kijk op hetutrechtsarchief.nl.

Deze applicatie is gemaakt voor de tentoonstelling ‘Ontmoet de Oudegracht’ (2027), ter gelegenheid van 900 jaar Oudegracht. De film werd in 1929 opgenomen vanaf een varende boot en is een fragment uit ‘Utrecht, zooals u het niet kent’ (Polygoon, 1929), uit de collectie van Het Utrechts Archief.

Ontwerp en ontwikkeling: Tobias en Valerio, studenten Web Development aan het Grafisch Lyceum Utrecht (2026).

Kaartgegevens: © OpenStreetMap-bijdragers.'),
('colofon_text_en', 'Het Utrechts Archief is the memory of the city and province of Utrecht. We collect, preserve and open up sources about the history of Utrecht, so that they are available to everyone. Visit our exhibition at Hamburgerstraat 28 in Utrecht or go to hetutrechtsarchief.nl.

This application was made for the exhibition ‘Meet the Oudegracht’ (2027), celebrating 900 years of the Oudegracht. The film was shot in 1929 from a sailing boat and is a fragment of ‘Utrecht, zooals u het niet kent’ (Polygoon, 1929), from the collection of Het Utrechts Archief.

Design and development: Tobias and Valerio, Web Development students at Grafisch Lyceum Utrecht (2026).

Map data: © OpenStreetMap contributors.'),
('video_path', 'assets/video/oudegracht-1929.mp4'),
('poster_path', 'assets/video/poster.jpg'),
('idle_timeout', '120'),
('sound_default', '1'),
('default_lang', 'nl'),
('route_shape', '[[52.088175,5.121539],[52.088364,5.121468],[52.088402,5.121454],[52.088439,5.121441],[52.088749,5.121315],[52.088896,5.121274],[52.089053,5.121227],[52.089204,5.121169],[52.089293,5.121127],[52.089413,5.121071],[52.089529,5.121005],[52.089645,5.120916],[52.089819,5.120765],[52.090019,5.120593],[52.090328,5.12042],[52.090393,5.120397],[52.090691,5.120275],[52.090939,5.12022],[52.091017,5.12019],[52.091152,5.120127],[52.091289,5.120012],[52.091365,5.119929],[52.091409,5.119858],[52.091646,5.119462],[52.091657,5.119408],[52.091691,5.119241],[52.091704,5.11909],[52.091675,5.118765],[52.091658,5.11842]]');

-- Ijkpunten: op welk moment in de film is de boot waar (afgeleid uit de filmbeelden)
INSERT INTO route_keyframes (time_sec, lat, lng, label) VALUES
(0.0,   52.088260, 5.121505, 'Begin film (net voor de Hamburgerbrug)'),
(4.0,   52.088390, 5.121460, 'Onder de Hamburgerbrug'),
(54.0,  52.089200, 5.121169, 'Onder de Gaardbrug'),
(104.0, 52.090400, 5.120394, 'Onder de Maartensbrug'),
(126.0, 52.091100, 5.120150, 'Onder de Kalisbrug'),
(154.0, 52.091500, 5.119720, 'Begin overkluizing Stadhuisbrug'),
(182.8, 52.091690, 5.119180, 'Einde film (onder het stadhuis)');

INSERT INTO locations (id, code, title_nl, title_en, text_nl, text_en, time_start, lat, lng) VALUES
(1, 'Start', 'Start van de vaartocht', 'Start of the boat trip',
 'Tussen de Gaardbrug en de Bezembrug ligt een bijzonder stuk van de Utrechtse Oudegracht. Je vindt er historische bruggen, oude handelshuizen, werfkelders en sporen van het middeleeuwse handelsleven. Een aantal plekken worden tijdens het boottochtje uitgelicht. Deze filmbeelden zijn in 1929 gemaakt vanaf een varende boot.',
 'Between the Gaardbrug and the Bezembrug lies a special stretch of Utrecht''s Oudegracht. Here you will find historic bridges, old merchants'' houses, wharf cellars and traces of medieval trade. A number of places are highlighted during the boat trip. This film was shot in 1929 from a sailing boat.',
 0.0, 52.088330, 5.121480),
(2, '1', 'De Gaardbrug', 'The Gaardbrug',
 'De Gaardbrug is een van de bruggen over de Utrechtse Oudegracht en ontleent haar naam aan de vroegere bisschoppelijke tuin, die ook wel de ‘gaard’ werd genoemd. Vanaf de brug is er zicht op de Oudegracht en de Domtoren, dit maakt het een populaire plek om foto’s te maken.',
 'The Gaardbrug is one of the bridges over Utrecht''s Oudegracht. It takes its name from the former bishop''s garden, which was also called the ‘gaard’. From the bridge you can see the Oudegracht and the Dom Tower, which makes it a popular spot for taking photos.',
 8.0, 52.089200, 5.121169),
(3, '1a', 'De middeleeuwse werven en werfkelders', 'The medieval wharves and wharf cellars',
 'Langs de gracht zie je de bijzondere combinatie van een hoger gelegen straat en een lager gelegen werf aan het water. Handelaren gebruikten de werfkelders om goederen op te slaan en rechtstreeks vanaf schepen aan te voeren. Zo groeide de Oudegracht uit tot een belangrijke handelsroute door de stad.',
 'Along the canal you can see the special combination of a raised street and a lower wharf at the water''s edge. Merchants used the wharf cellars to store goods and to bring them in directly from ships. This is how the Oudegracht grew into an important trade route through the city.',
 57.0, 52.089460, 5.120850),
(4, '1b', 'Café De Postillon / Gaardbrug (Oudegracht 148)', 'Café De Postillon / Gaardbrug (Oudegracht 148)',
 'Bij de Gaardbrug, op Oudegracht 148, zat café De Postillon. Bekijk de foto uit de collectie van Het Utrechts Archief.',
 'Café De Postillon was located near the Gaardbrug, at Oudegracht 148. Have a look at the photo from the collection of Het Utrechts Archief.',
 66.0, 52.089640, 5.121180),
(5, '1c', 'Lijnmarkt / Lichte Gaard', 'Lijnmarkt / Lichte Gaard',
 'Tussen de Gaardbrug en de Maartensbrug liggen de Lijnmarkt en de Lichte Gaard langs de Oudegracht. Bekijk de beelden uit de collectie van Het Utrechts Archief.',
 'Between the Gaardbrug and the Maartensbrug, the Lijnmarkt and the Lichte Gaard run along the Oudegracht. Have a look at the images from the collection of Het Utrechts Archief.',
 74.0, 52.089850, 5.120480),
(6, '2', 'De Maartensbrug', 'The Maartensbrug',
 'De Maartensbrug is de oudste brug over de Utrechtse Oudegracht. De brug werd oorspronkelijk de Borchbrug genoemd, omdat hij toegang gaf tot de bisschoppelijke burcht op de plek van het huidige Domplein. De eerste stenen brug werd in 1404 gebouwd en in 1906 verbreed om ruimte te maken voor het toenemende verkeer en de paardentram. De huidige naam verwijst naar Sint-Maarten, de beschermheilige van Utrecht.',
 'The Maartensbrug is the oldest bridge over Utrecht''s Oudegracht. The bridge was originally called the Borchbrug, because it gave access to the bishop''s castle on the site of today''s Domplein. The first stone bridge was built in 1404 and widened in 1906 to make room for the increasing traffic and the horse-drawn tram. Its current name refers to Saint Martin, the patron saint of Utrecht.',
 80.0, 52.090400, 5.120394),
(7, '2a', 'De Vismarkt', 'The Vismarkt (fish market)',
 'De Vismarkt is de oudste markt van Utrecht. Al eeuwenlang wordt op het gedeelte van de Oudegracht tussen de Stadhuisbrug en de Maartensbrug vis verhandeld. Dit deel van de gracht ontleent zijn naam dan ook aan de markt.',
 'The Vismarkt is the oldest market in Utrecht. For centuries, fish has been traded on the part of the Oudegracht between the Stadhuisbrug and the Maartensbrug. This part of the canal is therefore named after the market.',
 105.0, 52.090750, 5.120520),
(8, '3', 'De Kalisbrug', 'The Kalisbrug',
 'De Kalisbrug, ook wel Visbrug genoemd, vormde een belangrijk onderdeel van de Vismarkt en diende als visafslag. Wanneer er voldoende vis was aangevoerd, kondigde de stadsomroeper de verkoop aan. De vis werd vers gehouden in viskaren die in de gracht hingen en verkocht vanaf visbanken op de brug. De traditionele vismarkt verdween aan het begin van de 20e eeuw, maar in de winkels aan de Vismarkt bleven nog lange tijd visverkopers actief. De laatste traditionele viswinkel sloot in 1970.',
 'The Kalisbrug, also called the Visbrug (fish bridge), was an important part of the Vismarkt and served as a fish auction. When enough fish had been brought in, the town crier announced the sale. The fish was kept fresh in fish keeps hanging in the canal and was sold from fish stalls on the bridge. The traditional fish market disappeared at the beginning of the 20th century, but fishmongers remained active in the shops on the Vismarkt for a long time. The last traditional fish shop closed in 1970.',
 111.0, 52.091100, 5.120150),
(9, '5', 'De Stadhuisbrug en het stadhuis', 'The Stadhuisbrug and the city hall',
 'De Stadhuisbrug dankt haar naam aan het Utrechtse stadhuis dat direct aan de brug ligt. Op deze plek zetelde het stadsbestuur al vanaf de 14e eeuw. De brug ontstond in de 16e eeuw, toen twee bestaande bruggen, de Broodbrug en de Huidenbrug, met elkaar werden verbonden en overkluisd. Het plein dat hierdoor ontstond, werd gebruikt voor openbare afkondigingen van besluiten van het stadsbestuur en kreeg later de naam Stadhuisbrug.',
 'The Stadhuisbrug owes its name to Utrecht''s city hall, which stands right next to the bridge. The city council has been based here since the 14th century. The bridge was created in the 16th century, when two existing bridges, the Broodbrug and the Huidenbrug, were joined together and covered over. The square this created was used for public announcements of decisions by the city council and was later named the Stadhuisbrug.',
 134.0, 52.091500, 5.119720);

-- Filmstills (direct beschikbaar)
INSERT INTO images (location_id, file_path, alt_nl, alt_en, caption_nl, caption_en, source_url, sort_order) VALUES
(1, 'uploads/seed/still-start.jpg', 'Filmbeeld: de boot vaart onder een stenen brug door de Oudegracht in.', 'Film still: the boat sails under a stone bridge onto the Oudegracht.', 'Still uit de film, 1929', 'Still from the film, 1929', '', 0),
(2, 'uploads/seed/still-gaardbrug.jpg', 'Filmbeeld: de Gaardbrug met twee bogen, met bomen langs de werf.', 'Film still: the Gaardbrug with two arches and trees along the wharf.', 'De Gaardbrug in de film, 1929', 'The Gaardbrug in the film, 1929', '', 0),
(3, 'uploads/seed/still-werven.jpg', 'Filmbeeld: hoge huizen met werfkelders en een lage werf langs het water.', 'Film still: tall houses with wharf cellars and a low wharf along the water.', 'Werven en werfkelders in de film, 1929', 'Wharves and wharf cellars in the film, 1929', '', 0),
(4, 'uploads/seed/still-postillon.jpg', 'Filmbeeld: gevels langs de Oudegracht na de Gaardbrug.', 'Film still: facades along the Oudegracht after the Gaardbrug.', 'Gevels na de Gaardbrug in de film, 1929', 'Facades after the Gaardbrug in the film, 1929', '', 0),
(5, 'uploads/seed/still-lijnmarkt.jpg', 'Filmbeeld: een rij gevels langs de gracht, in de verte een brug met een tram.', 'Film still: a row of facades along the canal, in the distance a bridge with a tram.', 'Richting de Maartensbrug in de film, 1929', 'Towards the Maartensbrug in the film, 1929', '', 0),
(6, 'uploads/seed/still-maartensbrug.jpg', 'Filmbeeld: de Maartensbrug met een grote boog, kinderen kijken over de reling.', 'Film still: the Maartensbrug with a large arch, children look over the railing.', 'De Maartensbrug in de film, 1929', 'The Maartensbrug in the film, 1929', '', 0),
(7, 'uploads/seed/still-vismarkt.jpg', 'Filmbeeld: onder de Maartensbrug door zie je de overkapping van de Vismarkt.', 'Film still: through the Maartensbrug you can see the roof of the Vismarkt.', 'Zicht op de Vismarkt in de film, 1929', 'View of the Vismarkt in the film, 1929', '', 0),
(8, 'uploads/seed/still-kalisbrug.jpg', 'Filmbeeld: de Kalisbrug met een grote overkapping voor de vishandel.', 'Film still: the Kalisbrug with a large roof for the fish trade.', 'De Kalisbrug in de film, 1929', 'The Kalisbrug in the film, 1929', '', 0),
(9, 'uploads/seed/still-stadhuisbrug.jpg', 'Filmbeeld: veel mensen staan op de Stadhuisbrug en kijken naar de boot.', 'Film still: many people stand on the Stadhuisbrug and watch the boat.', 'De Stadhuisbrug in de film, 1929', 'The Stadhuisbrug in the film, 1929', '', 0);

-- Archiefbeelden uit het bronmateriaal. Het beeldbestand moet nog via het CMS
-- worden geüpload (downloaden via de link in source_url).
INSERT INTO images (location_id, file_path, alt_nl, alt_en, caption_nl, caption_en, source_url, sort_order) VALUES
(2, NULL, 'Archiefbeeld van de Gaardbrug', 'Archive image of the Gaardbrug', 'De Gaardbrug – Het Utrechts Archief', 'The Gaardbrug – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/E154E77CBAE1BBADE0538F04000A554F', 1),
(2, NULL, 'Archiefbeeld van de Gaardbrug', 'Archive image of the Gaardbrug', 'De Gaardbrug – Het Utrechts Archief', 'The Gaardbrug – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/0B35692A2EFE5C49924AB82E3B6FEA43', 2),
(3, NULL, 'Archiefbeeld van werven en werfkelders', 'Archive image of wharves and wharf cellars', 'Werven en werfkelders – Het Utrechts Archief', 'Wharves and wharf cellars – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/17304FEB14DD50B580B52031DBDAE08C', 1),
(4, NULL, 'Archiefbeeld van café De Postillon bij de Gaardbrug', 'Archive image of café De Postillon near the Gaardbrug', 'Café De Postillon – Het Utrechts Archief', 'Café De Postillon – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/FF48325FF02695B5E0538F04000A4889', 1),
(5, NULL, 'Archiefbeeld van de Lijnmarkt', 'Archive image of the Lijnmarkt', 'Lijnmarkt / Lichte Gaard – Het Utrechts Archief', 'Lijnmarkt / Lichte Gaard – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/B92A187339A5B6C3E0534701000ABA07', 1),
(5, NULL, 'Archiefbeeld van de Lijnmarkt', 'Archive image of the Lijnmarkt', 'Lijnmarkt / Lichte Gaard – Het Utrechts Archief', 'Lijnmarkt / Lichte Gaard – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/74208D558E535B50BA7C6690258D82BD', 2),
(5, NULL, 'Archiefbeeld van de Lijnmarkt', 'Archive image of the Lijnmarkt', 'Lijnmarkt / Lichte Gaard – Het Utrechts Archief', 'Lijnmarkt / Lichte Gaard – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/FCC5D27D5122834BE0538F04000A363D', 3),
(5, NULL, 'Archiefbeeld van de Lichte Gaard', 'Archive image of the Lichte Gaard', 'Lijnmarkt / Lichte Gaard – Het Utrechts Archief', 'Lijnmarkt / Lichte Gaard – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/914585185317B66CE0534701000A4FFB', 4),
(5, NULL, 'Archiefbeeld van de Lichte Gaard', 'Archive image of the Lichte Gaard', 'Lijnmarkt / Lichte Gaard – Het Utrechts Archief', 'Lijnmarkt / Lichte Gaard – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/E7B5AE826B105025BA2D34396DA909A1', 5),
(6, NULL, 'Archiefbeeld van de Maartensbrug', 'Archive image of the Maartensbrug', 'De Maartensbrug – Het Utrechts Archief', 'The Maartensbrug – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/C744769E072555D49E2E03E92DBCB604', 1),
(6, NULL, 'Archiefbeeld van de Maartensbrug', 'Archive image of the Maartensbrug', 'De Maartensbrug – Het Utrechts Archief', 'The Maartensbrug – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/62665B8EA2525EC3A01EDA19075CF809', 2),
(6, NULL, 'Archiefbeeld van de Maartensbrug', 'Archive image of the Maartensbrug', 'De Maartensbrug – Het Utrechts Archief', 'The Maartensbrug – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/B2BD88E3DE5B2173E0534701000A486F', 3),
(6, NULL, 'Archiefbeeld van de Maartensbrug', 'Archive image of the Maartensbrug', 'De Maartensbrug – Het Utrechts Archief', 'The Maartensbrug – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/9196B3E9A5CA84CCE0534701000AE217', 4),
(6, NULL, 'Archiefbeeld van de Maartensbrug', 'Archive image of the Maartensbrug', 'De Maartensbrug – Het Utrechts Archief', 'The Maartensbrug – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/40B5CB65EE7835E2E0638F04000A82E2', 5),
(7, NULL, 'Archiefbeeld van de Vismarkt', 'Archive image of the Vismarkt', 'De Vismarkt – Het Utrechts Archief', 'The Vismarkt – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/72DD2DCB9BAC546FBBBCF5C1111CC735', 1),
(8, NULL, 'Archiefbeeld van de Kalisbrug', 'Archive image of the Kalisbrug', 'De Kalisbrug – Het Utrechts Archief', 'The Kalisbrug – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/452C4EF2E0F15EDA9ACADF86F8E57F51', 1),
(8, NULL, 'Archiefbeeld van de Kalisbrug', 'Archive image of the Kalisbrug', 'De Kalisbrug – Het Utrechts Archief', 'The Kalisbrug – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/B92F162A1FAB12C0E0534701000A2676', 2),
(8, NULL, 'Archiefbeeld van de Kalisbrug', 'Archive image of the Kalisbrug', 'De Kalisbrug – Het Utrechts Archief', 'The Kalisbrug – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/B92C390A7BF7CB12E0534701000AB712', 3),
(9, NULL, 'Archiefbeeld van de Stadhuisbrug', 'Archive image of the Stadhuisbrug', 'De Stadhuisbrug – Het Utrechts Archief', 'The Stadhuisbrug – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/AA8056D41AB75229B8D85A70192C714D', 1),
(9, NULL, 'Archiefbeeld van de Stadhuisbrug', 'Archive image of the Stadhuisbrug', 'De Stadhuisbrug – Het Utrechts Archief', 'The Stadhuisbrug – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/E368FFAC3A8A51798AB601A94CEAB7AE', 2),
(9, NULL, 'Archiefbeeld van de Stadhuisbrug', 'Archive image of the Stadhuisbrug', 'De Stadhuisbrug – Het Utrechts Archief', 'The Stadhuisbrug – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/DB73D181F47BBAE0E0538F04000AC07C', 3),
(9, NULL, 'Archiefbeeld van het stadhuis', 'Archive image of the city hall', 'Het stadhuis – Het Utrechts Archief', 'The city hall – Het Utrechts Archief', 'https://hetutrechtsarchief.nl/beeld/B92BB223D89518E0E0534701000A7B09', 4);

INSERT INTO quiz_questions (location_id, question_nl, question_en, answer1_nl, answer1_en, answer2_nl, answer2_en, answer3_nl, answer3_en, correct_answer, explanation_nl, explanation_en, sort_order) VALUES
(2, 'Waar komt de naam Gaardbrug vandaan?', 'Where does the name Gaardbrug come from?',
 'Van een bewaker (garde)', 'From a guard', 'Van de tuin van de bisschop', 'From the bishop''s garden', 'Van een groentemarkt', 'From a vegetable market', 2,
 'De bisschoppelijke tuin werd de ‘gaard’ genoemd.', 'The bishop''s garden was called the ‘gaard’.', 1),
(3, 'Waarvoor gebruikten handelaren de werfkelders?', 'What did merchants use the wharf cellars for?',
 'Om in te wonen', 'To live in', 'Als gevangenis', 'As a prison', 'Om goederen op te slaan', 'To store goods', 3,
 'Goederen gingen rechtstreeks van het schip de kelder in.', 'Goods went straight from the ship into the cellar.', 2),
(6, 'Wat is de oudste brug over de Oudegracht?', 'What is the oldest bridge over the Oudegracht?',
 'De Maartensbrug', 'The Maartensbrug', 'De Stadhuisbrug', 'The Stadhuisbrug', 'De Kalisbrug', 'The Kalisbrug', 1,
 'De eerste stenen Maartensbrug werd al in 1404 gebouwd.', 'The first stone Maartensbrug was built as early as 1404.', 3),
(6, 'Waarom werd de Maartensbrug in 1906 breder gemaakt?', 'Why was the Maartensbrug made wider in 1906?',
 'Voor grotere boten', 'For bigger boats', 'Voor meer verkeer en de paardentram', 'For more traffic and the horse-drawn tram', 'Voor een markt', 'For a market', 2,
 'Er kwam steeds meer verkeer, en de paardentram moest erover kunnen.', 'Traffic kept growing, and the horse-drawn tram had to be able to cross.', 4),
(8, 'Hoe bleef de vis op de Vismarkt vers?', 'How was the fish at the Vismarkt kept fresh?',
 'In viskaren in de gracht', 'In fish keeps in the canal', 'In een ijskast', 'In a fridge', 'In zout in de kelder', 'In salt in the cellar', 1,
 'De viskaren hingen in het water van de gracht.', 'The fish keeps hung in the water of the canal.', 5),
(8, 'Wanneer sloot de laatste traditionele viswinkel aan de Vismarkt?', 'When did the last traditional fish shop on the Vismarkt close?',
 'In 1929', 'In 1929', 'In 1970', 'In 1970', 'In 2000', 'In 2000', 2,
 'De vismarkt verdween rond 1900, maar de laatste viswinkel bleef tot 1970.', 'The fish market disappeared around 1900, but the last fish shop stayed until 1970.', 6),
(9, 'Van welke twee bruggen is de Stadhuisbrug gemaakt?', 'Which two bridges were joined to make the Stadhuisbrug?',
 'Gaardbrug en Bezembrug', 'Gaardbrug and Bezembrug', 'Broodbrug en Huidenbrug', 'Broodbrug and Huidenbrug', 'Kalisbrug en Maartensbrug', 'Kalisbrug and Maartensbrug', 2,
 'In de 16e eeuw werden de Broodbrug en de Huidenbrug verbonden en overkluisd.', 'In the 16th century the Broodbrug and the Huidenbrug were joined and covered over.', 7),
(NULL, 'Hoe oud wordt de Oudegracht in 2027?', 'How old will the Oudegracht be in 2027?',
 '500 jaar', '500 years', '900 jaar', '900 years', '1000 jaar', '1000 years', 2,
 'Daarom is er de tentoonstelling ‘Ontmoet de Oudegracht’!', 'That is why there is the exhibition ‘Meet the Oudegracht’!', 8);
