# Debriefing – Het Utrechts Archief: ‘Ontmoet de Oudegracht’

## 1. Algemene informatie

| | |
|---|---|
| **Opdrachtgever** | Het Utrechts Archief (HUA), Hamburgerstraat 28, 3512 NS Utrecht |
| **Contactpersoon** | Ellen Blom, educator – e.blom@hetutrechtsarchief.nl |
| **Briefing ontvangen** | 28 oktober 2026 (schriftelijke briefing ‘Ontwikkeling informatieve website waarin video gecombineerd wordt met bronmateriaal uit Het Utrechts Archief’) |
| **Datum toelichting** | woensdag 11 november 2026, 13:15 (Ellen Blom op school) |
| **Deelnemers** | Ellen Blom (HUA), Tobias en Valerio (team Grachtgenoten), docenten Web Development |
| **Eindpresentatie** | maandag 7 december 2026, 10:00–12:00, auditorium Het Utrechts Archief, voor een jury |

## 2. Doel van het gesprek

Toelichting door de opdrachtgever op de opdrachtomschrijving, beantwoorden van onze vragen en afstemmen van verwachtingen over de webapplicatie en het CMS.

## 3. Vraag van de klant

### Achtergrond
Het Utrechts Archief is ‘hét geheugen van de stad en provincie Utrecht’: het verzamelt, bewaart en ontsluit bronnen over de Utrechtse geschiedenis (ca. 35 km archief in ca. 1400 archieven, op twee locaties). In **maart 2027** opent de tijdelijke tentoonstelling **‘Ontmoet de Oudegracht’**, omdat de Oudegracht in 2027 **900 jaar** bestaat. De tentoonstelling laat zien hoe de Oudegracht door de eeuwen heen veranderde en wat de plek betekent voor Utrecht; bezoekers moeten met nieuwe ogen naar de Oudegracht en de waarde van de werven kijken.

### De opdracht in onze eigen woorden
Maak een **interactieve, informatieve webapplicatie voor een groot touchscreen (digibord)** in de tentoonstelling. De basis is een **filmopname uit 1929**, gemaakt vanaf een varende boot op de Oudegracht (van net voor de Gaardbrug tot onder het stadhuis/de Stadhuisbrug). Naast de film loopt een **interactieve kaart live mee**. Op basis van **waar de boot vaart** krijgt de bezoeker **informatie en archiefbeelden** over de plek. Op de kaart kan de bezoeker een punt aantikken; de film ‘vaart’ er dan naartoe (**vooruit of achteruit spoelen**). Daarnaast maken we een **CMS** waarmee medewerkers zonder technische kennis alles kunnen beheren.

### Doelgroep
**Families**: bezoekers in verschillende samenstellingen van leeftijd en achtergrond (kinderen, ouders, grootouders, ook anderstaligen). Gevolgen: korte, begrijpelijke teksten, grote knoppen, speels maar niet kinderachtig, ook aantrekkelijk om naar te kijken zonder zelf te bedienen.

### Bronmateriaal
- De film (1929, Polygoon) – fragment uit ‘Utrecht, zooals u het niet kent’
- ‘Bronmateriaal Oudegracht’ met teksten en links naar archiefbeelden per plek, in de volgorde van de route. **Bruggen zijn de ijkpunten** (1, 2, 3, 5), tussenliggende plekken krijgen een letter (1a, 1b, …). Bij meer dan drie beelden mogen we zelf een selectie maken. De teksten moeten als info worden opgenomen en de beelden op de juiste plekken verschijnen.
- Huisstijlmanual en de website hetutrechtsarchief.nl (kleuren, lettertype, logo, stijlkenmerken)

### Geografisch bereik
Lokaal: één scherm in de tentoonstelling in Utrecht. Wel tweetalig (NL/EN) als wens, voor internationale bezoekers.

## 4. Eisen en wensen (MoSCoW)

### Must have (eisen)
| # | Eis | Bron |
|---|---|---|
| E1 | De video vormt de basis van de applicatie (vrije keuze hoe hij in beeld komt) | briefing, Q&A |
| E2 | Interactieve kaart naast de video die **live meeloopt** | briefing |
| E3 | Informatie en archiefbeelden bij punten **op basis van waar je vaart** (teksten en beelden uit het bronmateriaal, op de juiste plek) | briefing, bronmateriaal |
| E4 | Punten op de kaart **aanklikken** om ernaartoe te ‘varen’ (vooruit/achteruit) | briefing |
| E5 | Geschikt voor een **groot digibord met touch**: schaal en bediening, **geen mouseover** | briefing, techniek |
| E6 | **Responsive**: verschillende formaten en schermverhoudingen (vooral digibordformaat) | techniek |
| E7 | **Korte uitleg bij het opstarten** (pop-up die weg te klikken is) | Q&A |
| E8 | Aantrekkelijk om **op afstand te bekijken zonder interactie** | Q&A |
| E9 | **Logo** van HUA en een knop met **colofon-pop-up** (info over HUA, de applicatie en de makers) | aanvulling opdracht |
| E10 | **Huisstijl** van HUA: kleuren, lettertype, logo, stijlkenmerken | Q&A, huisstijl |
| E11 | **WCAG 2.1 niveau AA** (overheidsinstelling) | Q&A, techniek |
| E12 | **CMS**: gebruiksvriendelijk, zonder technische kennis te bedienen, content en punten beheren (aanmaken, wijzigen, verwijderen), met foutafhandeling en basisrechten | aanvulling opdracht, leerdoelen |
| E13 | Webtechniek (vrije keuze); server met PHP en MySQL, geen Node.js-backend | techniek, TO-format |

### Should / could have (wensen)
| # | Wens | Prioriteit |
|---|---|---|
| W1 | **Meerdere talen** (NL/EN) – ‘zou geweldig zijn’ | should |
| W2 | **Geluidseffecten** (geen muziek) – ‘zou heel leuk zijn’ | should |
| W3 | **Mini-map** / positie-indicator onder in beeld | should |
| W4 | **Animaties**, mits ondersteunend en functioneel | should |
| W5 | **Quiz of game** – mag, hoeft niet | could |
| W6 | Google Maps in 3D | could (niet gekozen: vereist API-sleutel en betaalde dienst; OpenStreetMap is gratis en werkt zonder account) |

### Won’t have (nu niet)
- Accounts of gegevens van bezoekers (privacy: we slaan niets van bezoekers op)
- Een app voor in de app-store: het blijft een webapplicatie

## 5. Huidige situatie van de klant
- HUA heeft een eigen website en huisstijl, maar nog geen interactieve toepassing bij deze film.
- De film staat online als fragment (Facebook-reel van HUA); de archiefbeelden staan in de online beeldbank.
- Er is een digibord/groot touchscreen in de tentoonstelling.
- Budget: schoolproject; zie [offerte](05-offerte.md).

## 6. Doelstellingen en succescriteria
- Bezoekers (families) begrijpen binnen een minuut hoe de app werkt (uitleg + grote knoppen).
- Elke plek uit het bronmateriaal is met tekst en beeld op het goede moment te zien.
- De boot op de kaart staat op ieder moment ongeveer op de goede plek (binnen enkele tientallen meters).
- Een medewerker kan zonder hulp een tekst wijzigen en een beeld uploaden (gebruikerstest CMS).
- Automatische toegankelijkheidstest (axe, WCAG 2.1 AA): 0 overtredingen.
- De jury van HUA kiest ons product als winnaar.

## 7. Actiepunten en verantwoordelijkheden

| Actie | Wie | Wanneer |
|---|---|---|
| Opdrachtomschrijving, bronmateriaal en film bestuderen | Tobias, Valerio | week 1 |
| Huisstijl en toegankelijkheid onderzoeken | Valerio | week 1 |
| Vragen voor Ellen voorbereiden en stellen | Tobias, Valerio | 11 november |
| Plan van aanpak, technisch ontwerp, planning, offerte | Tobias, Valerio | week 1–2 |
| Webapplicatie bouwen | Valerio (lead), Tobias | week 2–3 |
| CMS en database bouwen | Tobias (lead), Valerio | week 2–3 |
| Testen (functioneel, toegankelijkheid, devices, gebruikerstest) | Tobias, Valerio | week 3–4 |
| Demonstratievideo en eindpresentatie | Tobias, Valerio | week 4 |

## 8. Vragen en antwoorden

### Beantwoord door de opdrachtgever (Q&A, toelichting 11 november)
| Vraag | Antwoord |
|---|---|
| Moet het mogelijk zijn een taal in te stellen? | Een wens, geen must. Zou een hele goede aanvulling zijn. |
| Is er een huisstijl? | Ja, er is een huisstijldocument aangeleverd. |
| Hoe moet de video in beeld komen? | De video is de basis; vrij te bepalen hoe. |
| Mogen we een quiz of game maken? | Hoeft niet, mag wel. |
| Moet er geluid in? | Zou heel leuk zijn. Geen muziek, wel geluiden. |
| Speciale aandacht voor toegankelijkheid? | Ja, het is een overheidsinstelling (richtlijnen rijksoverheid, WCAG 2.1 AA). |
| Hoe ziet het begin eruit? | Korte uitleg over wat de applicatie is en kan, bijvoorbeeld in een pop-up die weg te klikken is. Ook aantrekkelijk om op afstand te bekijken zonder interactie. |
| Hoe bedien je de video? | Slepen met je vinger, pijltjesknoppen of knoppen: aan ons. |
| Mogen we animaties gebruiken? | Ja, als ze ondersteunend en functioneel zijn. |
| Moet er iets in dat laat zien waar je bent? | Misschien een mini-map onder in beeld: aan ons. |

### Nog openstaande vragen / onduidelijkheden
1. **Welke onderdelen moeten via het CMS aanpasbaar zijn?** Onze aanname: alle teksten (NL/EN), punten (tijd en plek), afbeeldingen, vaarroute, quiz, intro- en colofontekst, en de film zelf.
2. **Archiefbeelden in hoge resolutie**: kan HUA de beeldbestanden aanleveren? De links in het bronmateriaal verwijzen naar de online beeldbank; wij voegen de beelden via het CMS toe. Mogen we ze gebruiken (rechten) en tonen met een link/QR naar de beeldbank?
3. **Tekst bij 1b (Café De Postillon) en 1c (Lijnmarkt/Lichte Gaard)** ontbreekt in het bronmateriaal. Komt die nog (‘meer informatie wordt nog aangeleverd’)? Wij hebben een korte neutrale tekst gemaakt die in het CMS aan te vullen is.
4. **Nummer 4** ontbreekt in de lijst (na de Kalisbrug (3) volgt de Stadhuisbrug (5)). Bewust? Wij hebben de nummering van het bronmateriaal aangehouden.
5. **Route**: de briefing noemt ‘van de Gaardbrug tot de Bezembrug’, het bronmateriaal ‘tot het stadhuis onder de Stadhuisbrug’. Volgens de kaart ligt de Bezembrug direct ná de Stadhuisbrug; de film eindigt onder het stadhuis. Klopt dat?
6. **Hardware**: welk digibord (formaat, resolutie, besturingssysteem, browser)? Is er internet (voor de kaarttegels)? Is er geluid/speakers?
7. **Hosting**: waar komt de applicatie te staan (server van HUA of van school)? Wie beheert die technisch?
8. **Verwachtingen voor de presentatie** op 7 december: hoeveel tijd per team, welke apparatuur is aanwezig?

## 9. Afsluitende opmerkingen
- De bruggen zijn de ijkpunten van de route; dat gebruiken we ook voor de synchronisatie tussen film en kaart.
- De film is een stomme film: er zit geen geluid in. Geluidseffecten moeten dus van de app komen (geen muziek).
- Het CMS wordt niet expliciet in de briefing van HUA gevraagd maar hoort er wel bij (aanvulling school).

## 10. Follow-up
- Debriefing en open vragen terugkoppelen aan Ellen Blom (e-mail) en akkoord vragen.
- Offerte ter akkoord voorleggen.
- Tussentijdse demo voor de docent aan het eind van week 3; eindpresentatie 7 december bij HUA.
