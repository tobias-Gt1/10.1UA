# Testrapport – ‘Ontmoet de Oudegracht’

**Team:** Grachtgenoten · **Versie:** 1.0 · **Testdatum automatische tests:** 24 november 2026

## 1. Samenvatting

| Onderdeel | Resultaat |
|---|---|
| Automatische end-to-end-tests (app + CMS + responsive) | **53 van 53 geslaagd** |
| Toegankelijkheid (axe-core, WCAG 2.0/2.1 A + AA) | **0 overtredingen** op 4 app-schermen/dialogen en 12 CMS-pagina’s |
| HTML-validatie (html-validate, standaardregels) | **0 fouten** op 13 pagina’s (na 1 verbetering, zie §6) |
| Beveiliging (XSS, CSRF, uploads, brute force, rechten, headers) | **geslaagd** |
| Laadtijd | DOMContentLoaded ± 0,2 s lokaal; HTML-pagina 31 kB; film 20 MB (laadt progressief) |
| Nog uit te voeren | tests op het echte digibord, iPad/Android, Safari/Firefox/Edge, schermlezer, gebruikerstest, online-tests (securityheaders.com, W3C) — zie §5 |

## 2. Testomgeving

| | |
|---|---|
| Server | PHP 8.3 (ingebouwde server met `dev-router.php`, 8 workers), MariaDB 10.11 |
| Browser (automatisch) | Chromium via Playwright 1.63 |
| Toegankelijkheid | axe-core 4.10 (tags wcag2a, wcag2aa, wcag21a, wcag21aa) |
| HTML | html-validate 9.4 (html-validate:standard) |
| Schermen | 1920×1080 (digibord), 3840×2160 (4K, DPR 2), iPad liggend en staand, iPhone 13, 1366×768, 320×640 (400% zoom) |
| Testdata | verse database (`php bin/install.php --fresh`) |

Opnieuw uitvoeren: zie [README – Tests](../README.md#tests). De tests staan in [`tests/e2e.mjs`](../tests/e2e.mjs).

## 3. Testplan en resultaten (automatisch)

A = webapplicatie, R = responsive, C = CMS.

| ID | Test | Resultaat | Opmerking / meting |
|---|---|---|---|
| A01 | Applicatie laadt binnen 4 seconden | ✅ geslaagd | DOMContentLoaded na 145 ms (lokaal) |
| A02 | Introductie (pop-up) verschijnt bij het opstarten | ✅ geslaagd |  |
| A03 | Film speelt automatisch af op de achtergrond (wachtscherm) | ✅ geslaagd |  |
| A04 | Toegankelijkheid wachtscherm (axe, WCAG 2.1 AA) | ✅ geslaagd | 0 overtredingen |
| A05 | Startknop sluit de introductie | ✅ geslaagd |  |
| A06 | Kaart toont route, boot en een marker per punt | ✅ geslaagd | 9 markers |
| A07 | Boot loopt live mee met de film | ✅ geslaagd |  |
| A08 | Info verandert op basis van de plek in de film | ✅ geslaagd | De Maartensbrug |
| A09 | Tik op marker op de kaart → vaart vooruit naar dat punt (ffwd) | ✅ geslaagd | aangekomen op 134.1 s |
| A10 | Hoofdstukknop → vaart achteruit naar een eerder punt | ✅ geslaagd | aangekomen op 8.1 s |
| A11 | Slepen over de film spoelt de film | ✅ geslaagd | 8.1 s → 31.0 s |
| A12 | Afspelen/pauzeren met de knop | ✅ geslaagd | label in pauze: “Film afspelen” |
| A13 | Tijdlijn (schuifje) is met het toetsenbord te bedienen | ✅ geslaagd | aria-valuetext: “0 minuten 30 seconden van 3 minuten 2 seconden, 1 De Gaardbrug” |
| A14 | Afbeelding vergroten en inzoomen (lightbox) | ✅ geslaagd |  |
| A15 | Taal wisselen naar Engels en terug | ✅ geslaagd |  |
| A16 | Geluid aan/uit | ✅ geslaagd |  |
| A17 | Colofon met logo en makers | ✅ geslaagd |  |
| A18 | Quiz helemaal doorlopen | ✅ geslaagd | Je had 2 van de 8 vragen goed! |
| A19 | Toegankelijkheid hoofdscherm (axe, WCAG 2.1 AA) | ✅ geslaagd | 0 overtredingen |
| A20 | Alle knoppen zijn groot genoeg voor touch (≥ 44×44 px) | ✅ geslaagd |  |
| A21 | Geen fouten in de console | ✅ geslaagd |  |
| R-digibord-1920x1080 | Responsive: digibord-1920x1080 | ✅ geslaagd |  |
| R-digibord-4k-3840x2160 | Responsive: digibord-4k-3840x2160 | ✅ geslaagd |  |
| R-ipad-liggend | Responsive: ipad-liggend | ✅ geslaagd |  |
| R-ipad-staand | Responsive: ipad-staand | ✅ geslaagd |  |
| R-telefoon | Responsive: telefoon | ✅ geslaagd |  |
| R-laptop-1366x768 | Responsive: laptop-1366x768 | ✅ geslaagd |  |
| A22 | Werkt bij 400% zoom (320 px breed) zonder horizontaal scrollen | ✅ geslaagd |  |
| A23 | Bewegingen uit bij “verminderde beweging” (prefers-reduced-motion) | ✅ geslaagd | direct gesprongen, geen animatie |
| C01 | CMS is afgeschermd: niet ingelogd → inlogpagina | ✅ geslaagd |  |
| C02 | Toegankelijkheid inlogpagina (axe) | ✅ geslaagd |  |
| C03 | Verkeerd wachtwoord → duidelijke foutmelding | ✅ geslaagd |  |
| C04 | Inloggen met startwachtwoord → verplicht eigen wachtwoord kiezen | ✅ geslaagd |  |
| C05 | Wachtwoord wijzigen: validatie (zwak / niet gelijk) | ✅ geslaagd | Het wachtwoord moet minstens 10 tekens lang zijn. / De twee nieuwe wachtwoorden zijn niet hetzelfde. |
| C06 | Wachtwoord wijzigen lukt → overzicht | ✅ geslaagd |  |
| C07 | Punt bewerken: Engelse titel wijzigen → zichtbaar in de app-API | ✅ geslaagd |  |
| C08 | Validatie: lege titel en ongeldige tijd geven foutmeldingen | ✅ geslaagd |  |
| C09 | Nieuw punt met kaartklik en tijd uit video; XSS-invoer wordt veilig getoond | ✅ geslaagd | tijd uit video: 122 s |
| C10 | XSS-titel voert in de app géén script uit | ✅ geslaagd |  |
| C11 | Archiefbeeld uploaden bij een punt | ✅ geslaagd | uploads/images/c979d79ae5bc3c339afdb437c15c4f65.jpg |
| C12 | Upload van een nep-afbeelding (tekstbestand als .jpg) wordt geweigerd | ✅ geslaagd |  |
| C13 | Volgorde van afbeeldingen wijzigen | ✅ geslaagd |  |
| C14 | Vaarroute: ongeldig ijkpunt geweigerd, geldig ijkpunt opgeslagen | ✅ geslaagd |  |
| C15 | Quizvraag toevoegen en verwijderen | ✅ geslaagd |  |
| C16 | Instellingen: validatie en opslaan | ✅ geslaagd |  |
| C17 | Formulier zonder geldig CSRF-token wordt geweigerd | ✅ geslaagd | status 303 |
| C18 | Gebruiker (redacteur) aanmaken; redacteur kan geen gebruikers beheren | ✅ geslaagd |  |
| C19 | Toegankelijkheid CMS-pagina’s (axe) | ✅ geslaagd | 11 pagina’s, 0 overtredingen |
| C20 | Uitloggen | ✅ geslaagd |  |
| C21 | Na 5 mislukte pogingen wordt inloggen 15 minuten geblokkeerd | ✅ geslaagd |  |
| C22 | Beveiligingsheaders aanwezig | ✅ geslaagd |  |
| C23 | Geen JavaScript-fouten in het CMS | ✅ geslaagd |  |
| A24 | Na 30 s zonder aanraking terug naar het wachtscherm, in de standaardtaal | ✅ geslaagd |  |

## 4. Checklist oplevering (uit ‘Testen’, module 6.1)

| Punt | Status | Toelichting |
|---|---|---|
| Responsiveness | ✅ | 7 schermformaten automatisch getest, geen horizontaal scrollen (R-tests, A22) |
| Test op iOS (browsers) | ☐ week 4 | iPad-emulatie geslaagd; nog testen op een echte iPad (Safari) |
| Test op Android (browsers) | ☐ week 4 | nog testen op een Android-tablet (Chrome) |
| Test op Mac OSX / Windows | ☐ week 4 | Safari (Mac), Edge en Firefox (Windows) |
| Werken alle linkjes | ✅ | menu, terug-links, archieflinks (openen in nieuw tabblad, met melding voor schermlezers) |
| Komen alle afbeeldingen in beeld | ✅ / ☐ | filmstills ✅; 22 archiefbeelden moeten nog via het CMS worden geüpload (worden tot dan niet getoond; dashboard waarschuwt) |
| Formulieren: alle invoervelden, lege velden, verkeerde invoer | ✅ | C05, C08, C12, C14, C16: foutoverzicht bovenaan (krijgt focus), fout bij het veld, ingevulde waarden blijven staan |
| ‘Rare’ tekens en quotes | ✅ | C09: é ß 🚤, "quotes", 'apostrof', & — correct opgeslagen en getoond (utf8mb4) |
| HTML-invoer `<script>alert("hoi, kan jij dit lezen!");</script>` | ✅ | C09/C10: letterlijk als tekst getoond in CMS en app, geen script uitgevoerd |
| SEO: title-tags, meta-tags | ✅ | `<title>` per pagina, meta description en theme-color in de app; CMS heeft `noindex` (hoort niet in zoekmachines) |
| Grootte afbeeldingen | ✅ | uploads automatisch verkleind tot max. 2400 px (JPEG 85%); filmstills 60–100 kB; thumbnails `loading="lazy"` |
| Console op foutmeldingen / 404’s | ✅ | A21, C23: geen JavaScript-fouten |
| Laadtijd onder 4 seconden | ✅ | A01: 0,2 s lokaal; online opnieuw meten (☐ week 4) |
| Privacy statement / cookiemelding | n.v.t. | de app slaat geen gegevens van bezoekers op en zet geen cookies; het CMS gebruikt alleen een functionele sessiecookie (geen toestemming nodig) |
| Testdata verwijderd | ☐ bij oplevering | voor oplevering `php bin/install.php --fresh` en daarna alleen echte inhoud invoeren |
| User voor de klant aangemaakt | ☐ bij oplevering | beheerdersaccount voor Ellen Blom aanmaken via *Gebruikers* (tijdelijk wachtwoord) |
| Favicon toegevoegd | ✅ | SVG-favicon in huisstijl (paars met groenbeige streepjes) |
| URL’s van CMS afgeschermd | ✅ | C01: alle CMS-pagina’s sturen door naar inloggen; `app/`, `config/`, `database/`, `bin/` buiten de webroot + `Require all denied` |
| Rechten voor de klant goed ingesteld | ✅ | C18: redacteur ziet en opent ‘Gebruikers’ niet; minstens één beheerder blijft altijd bestaan |
| W3C-validator | ✅ / ☐ | lokaal html-validate: 0 fouten op 13 pagina’s; op de online versie nog door validator.w3.org halen |
| Security headers A/A+ (securityheaders.com) | ✅ / ☐ | CSP, X-Frame-Options, X-Content-Type-Options, Referrer-Policy, Permissions-Policy, COOP aanwezig (C22); HSTS wordt gezet onder HTTPS. Online meten na publicatie |
| WCAG 2.1 AA | ✅ / ☐ | axe: 0 overtredingen; toetsenbord, 400% zoom, reduced motion getest; nog handmatig met NVDA/VoiceOver |

## 5. Handmatige tests en gebruikerstest (nog uit te voeren in week 4)

Deze tests kunnen alleen met echte apparaten en mensen. Vul de resultaten in na het testen.

### 5.1 Apparaten en browsers
| Apparaat / browser | Film spoelen | Kaart + varen | Touch/slepen | Lightbox-zoom (knijpen) | Geluid | Resultaat |
|---|---|---|---|---|---|---|
| Digibord school (Chrome, kiosk) | | | | | | |
| iPad (Safari) | | | | | | |
| Android-tablet (Chrome) | | | | | | |
| Windows (Edge, Firefox) | | | | | | |
| Mac (Safari) | | | | | | |

### 5.2 Schermlezer en toetsenbord
| Scenario | NVDA + Firefox | VoiceOver + Safari |
|---|---|---|
| Intro wordt voorgelezen, ‘Start de vaartocht’ heeft focus | | |
| Nieuwe plek wordt gemeld (‘Nu bij 2: De Maartensbrug’) | | |
| Tijdlijn noemt tijd en plek | | |
| Kaartmarkers bereikbaar met Tab, Enter vaart erheen | | |
| Quiz: antwoord en feedback worden voorgelezen | | |
| CMS: fouten worden voorgelezen en zijn aan te klikken | | |

### 5.3 Gebruikerstest (format ‘Gebruikerstest’)
**Webapplicatie** – minimaal 3 testpersonen uit de doelgroep (bijv. een ouder met kind, een klasgenoot, iemand van 60+). Geen uitleg vooraf; hardop denken.

| # | Opdracht voor de testpersoon | Succes? | Tijd | Opmerkingen |
|---|---|---|---|---|
| 1 | Begin de vaartocht. | | | |
| 2 | Waar is de boot nu? Wijs het aan op de kaart. | | | |
| 3 | Vaar naar de Kalisbrug. | | | |
| 4 | Bekijk een foto van de Kalisbrug van dichtbij. | | | |
| 5 | Zet de app in het Engels en weer terug. | | | |
| 6 | Doe de quiz. | | | |
| 7 | Wie hebben deze app gemaakt? | | | |

Vragen na afloop: Wat vond je ervan (cijfer 1–10)? Wat was onduidelijk? Wat zou je missen? Las je de teksten? Wat vond je van de geluiden?

**CMS** – minimaal 2 testpersonen zonder technische kennis.

| # | Opdracht | Succes? | Tijd (doel < 5 min) | Opmerkingen |
|---|---|---|---|---|
| 1 | Log in en kies een eigen wachtwoord. | | | |
| 2 | Verander de Engelse tekst van de Vismarkt. | | | |
| 3 | Upload een foto bij de Gaardbrug met een goede beschrijving. | | | |
| 4 | Zet de Gaardbrug-informatie 2 seconden later in de film. | | | |
| 5 | Voeg een quizvraag toe. | | | |

## 6. Gevonden problemen en verbeteringen

Tijdens het ontwikkelen en testen gevonden en opgelost:

| # | Probleem | Oorzaak | Oplossing | Status |
|---|---|---|---|---|
| 1 | Film spoelt niet naar een ander moment (lokaal) | De ingebouwde PHP-server ondersteunt geen HTTP Range-verzoeken | `dev-router.php` levert video’s met Range-ondersteuning (op Apache/Nginx werkt dit vanzelf) | ✅ |
| 2 | Pagina laadt soms niet terwijl de film laadt (lokaal) | De ingebouwde server is standaard single-threaded | Starten met `PHP_CLI_SERVER_WORKERS` (README) | ✅ |
| 3 | Nummers op de kaart vallen over elkaar | Gracht loopt noord-zuid; kaart was breed en laag | Op het digibord drie kolommen met een hoge kaart; hele route standaard in beeld; tussenpunten aan hun kant van de gracht | ✅ |
| 4 | Kaart schoof steeds weg tijdens het afspelen | ‘Volg de boot’ schoof al mee als de boot niet in het midden stond | Alleen meeschuiven als de boot bijna uit beeld vaart | ✅ |
| 5 | Kaartnummers kleiner dan 44×44 px | 36 px gekozen | Vergroot naar 44 px (lange codes 52 px) | ✅ |
| 6 | Tik op de lege rand van een pop-up sloot de pop-up | Klik op de rand van `<dialog>` telt als klik op de dialoog | Alleen sluiten bij een tik echt buiten de pop-up | ✅ |
| 7 | Inline `style` op de foutpagina werd geblokkeerd | Strenge Content-Security-Policy (`style-src 'self'`) | CSS-klasse in het stylesheet | ✅ |
| 8 | `<img>` zonder `src` in de lightbox (HTML-validatie) | Afbeelding wordt pas bij openen gezet | Transparante placeholder als `src` | ✅ |
| 9 | Preload-hint voor video niet ondersteund (consolewaarschuwing) | `<link rel="preload" as="video">` wordt door Chrome niet ondersteund | Verwijderd; video heeft `preload="auto"` | ✅ |
| 10 | Bij een CSRF-fout terugsturen naar de ‘Referer’ | Kan misbruikt worden als open redirect | Altijd terug naar dezelfde CMS-pagina | ✅ |

Bevinding uit de testopzet zelf: axe-core kon in eerste instantie niet worden geladen omdat onze eigen Content-Security-Policy inline scripts blokkeert — een bevestiging dat de CSP werkt. De tests laden axe nu via het testprogramma.

## 7. Conclusie
Alle eisen uit de debriefing zijn gebouwd en automatisch getest; ook alle wensen (meertaligheid, geluid, mini-map/positie, animaties, quiz) zijn gerealiseerd. De automatische toegankelijkheidstest vindt geen overtredingen. Voor de oplevering moeten nog: de archiefbeelden worden geüpload, de tests op het echte digibord en mobiele apparaten worden gedaan, de gebruikerstests worden uitgevoerd en de online versie worden gecontroleerd (W3C, securityheaders.com, laadtijd).
