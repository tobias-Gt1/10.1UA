# Technisch Ontwerp – ‘Ontmoet de Oudegracht’

**Team:** Grachtgenoten (Tobias, Valerio) · **Versie:** 1.1, november 2026

## 1. Inleiding

### Doel en context
Dit document beschrijft hoe de interactieve webapplicatie en het CMS voor de tentoonstelling ‘Ontmoet de Oudegracht’ van Het Utrechts Archief technisch in elkaar zitten: de architectuur, de gekozen technieken, het datamodel, de beveiliging en de belangrijkste logica (vooral de koppeling tussen film en kaart).

### Overzicht
Hoofdstuk 2 beschrijft de systeemeisen, 3 de architectuur, 4 het datamodel, 5 de technieken, 6 de beveiliging, 7 de functionaliteiten en logica, 8 de gebruikersinterfaces en 9 het testplan.

## 2. Systeemeisen

### Server
- Webserver: Apache 2.4 (of Nginx) met **HTTPS**; `mod_headers` en `mod_expires` aanbevolen.
- **PHP 8.1 of hoger** met de extensies `pdo_mysql`, `gd` (afbeeldingen verkleinen), `fileinfo` (bestandstype controleren), `mbstring`.
- **MySQL 8** of **MariaDB 10.4+**, tekenset `utf8mb4`.
- **Geen Node.js** of andere JavaScript-backend nodig; er is geen build-stap.
- Schijfruimte: ± 25 MB voor de applicatie (film 20 MB) + geüploade beelden.
- `upload_max_filesize` / `post_max_size`: minimaal 10 MB (afbeeldingen); groter als HUA de film via het CMS wil vervangen.

### Client
- **Digibord/touchscreen** in de tentoonstelling (ontworpen voor 1920×1080, getest t/m 4K), browser in kiosk-/volledig-schermmodus.
- Laatste versies van Chrome, Edge, Firefox en Safari (desktop, iPadOS/iOS, Android).
- Internet voor de kaarttegels van OpenStreetMap (zonder internet blijven route, punten en boot werken).

## 3. Architectuur en componenten

### Architectuurmodel

```mermaid
flowchart LR
    subgraph Client["Browser (digibord)"]
        APP["Webapplicatie<br/>HTML · CSS · JS-modules<br/>Leaflet-kaart"]
    end
    subgraph Beheer["Browser (medewerker)"]
        CMSUI["CMS-pagina's<br/>(formulieren)"]
    end
    subgraph Server["Webserver (Apache + PHP 8)"]
        IDX["index.php<br/>app-pagina + inhoud als JSON"]
        API["api/content.php<br/>JSON (GET)"]
        ADM["admin/*.php<br/>CMS (sessie, CSRF)"]
        CORE["app/<br/>Database · Auth · Csrf<br/>Settings · Content · Upload"]
        FILES[("public/uploads<br/>afbeeldingen, video")]
    end
    DB[("MySQL / MariaDB")]
    OSM["OpenStreetMap<br/>kaarttegels"]

    APP -- "GET /" --> IDX
    APP -- "elke 5 min (in rust)" --> API
    APP -- "tegels" --> OSM
    CMSUI -- "GET/POST" --> ADM
    IDX --> CORE
    API --> CORE
    ADM --> CORE
    CORE -- "PDO, prepared statements" --> DB
    ADM -- "upload (GD)" --> FILES
    APP -- "film, beelden" --> FILES
```

**Werking in het kort**
1. Het digibord opent `index.php`. PHP haalt alle inhoud uit de database en zet die als JSON in de pagina (`<script type="application/json">`). Daardoor is er bij het starten maar één verzoek nodig.
2. De JavaScript-modules bouwen de interface op: film, kaart, informatie, dialogen.
3. Elke animatieframe kijkt `app.js` naar de tijd in de film, berekent de positie van de boot en het actieve punt.
4. Als niemand het scherm gebruikt, vraagt de app elke 5 minuten `api/content.php` op. Is de inhoud in het CMS veranderd, dan herlaadt de app zichzelf.
5. Medewerkers beheren de inhoud via `admin/`. Alle CMS-pagina’s gebruiken dezelfde kern in `app/`.

### Frontend
- **HTML5** met semantische elementen (`header`, `main`, `nav`, `section`, `aside`, `dialog`), één pagina.
- **CSS** (één bestand, geen framework): custom properties voor de huisstijl, CSS Grid/Flexbox, `rem`-eenheden die meeschalen met het scherm, media queries voor digibord (3 kolommen), tablet/laptop (2 kolommen) en staand/telefoon (1 kolom), `prefers-reduced-motion`.
- **JavaScript** als ES-modules, zonder framework:

| Module | Taak |
|---|---|
| `app.js` | hoofdscript: inhoud laden, hoofdlus, informatie, hoofdstukken, taal, geluid, dialogen, wachtscherm |
| `player.js` | film bedienen: afspelen/pauzeren, spoelen, slepen over de film, **varen naar** een tijdstip |
| `route.js` | geometrie: afstand langs de gracht, positie van de boot op tijdstip *t* |
| `map.js` | Leaflet-kaart: tegels, route, markers, boot, ‘volg de boot’ |
| `lightbox.js` | afbeelding groot bekijken met zoom (knijpen, dubbeltik, wiel, knoppen, toetsen) en QR-code |
| `quiz.js` | quiz met drie antwoorden en feedback |
| `sound.js` | geluidseffecten met de Web Audio API (geen bestanden, geen muziek) |
| `i18n.js` | vaste teksten NL/EN, taal wisselen |

### Backend
PHP zonder framework, zodat het op elke standaard PHP/MySQL-hosting draait en goed uit te leggen is.

```
src/
├── app/                 (niet via het web bereikbaar)
│   ├── bootstrap.php    config laden, beveiligingsheaders, sessie
│   ├── helpers.php      escapen (e()), redirect, tijd/coördinaten parsen, flashberichten
│   ├── Database.php     PDO-verbinding + query-helpers (prepared statements)
│   ├── Settings.php     sleutel/waarde-instellingen (teksten, gedrag)
│   ├── Content.php      stelt de JSON voor de app samen
│   ├── Auth.php         inloggen, rollen, wachtwoordregels, blokkade brute force
│   ├── Csrf.php         tokens tegen Cross-Site Request Forgery
│   ├── Upload.php       veilige uploads (type, grootte, opnieuw opslaan met GD)
│   ├── admin.php        kop/voet van CMS-pagina's, foutmeldingen
│   └── views/           foutpagina
├── bin/install.php      database installeren
├── config/              config.example.php (+ config.php, niet in Git)
├── database/            schema.sql, seed.sql
└── public/              webroot
    ├── index.php        webapplicatie
    ├── api/content.php  JSON-API (alleen GET)
    ├── admin/           CMS-pagina's (één bestand per pagina, POST-Redirect-GET)
    ├── assets/          css, js, img, video, vendor (Leaflet, qrcode)
    └── uploads/         geüploade bestanden (geen PHP-uitvoering)
```

Elke CMS-pagina volgt hetzelfde patroon: `Auth::requireLogin()` → bij POST `Csrf::verify()` → invoer valideren → opslaan met prepared statements → **redirect** met een flashbericht (POST-Redirect-GET, zodat herladen niets dubbel opslaat) → anders formulier tonen met foutmeldingen.

### Database
MySQL met InnoDB (foreign keys, transacties). Zie hoofdstuk 4.

## 4. Datamodel

### ERD

```mermaid
erDiagram
    LOCATIONS ||--o{ IMAGES : "heeft"
    LOCATIONS |o--o{ QUIZ_QUESTIONS : "hoort bij (optioneel)"
    USERS ||..o{ LOGIN_ATTEMPTS : "mislukte pogingen (op naam)"

    LOCATIONS {
        int id PK
        varchar code "1, 1a, Start"
        varchar title_nl
        varchar title_en
        text text_nl
        text text_en
        decimal time_start "seconde in de film"
        decimal lat
        decimal lng
        tinyint is_published
        datetime created_at
        datetime updated_at
    }
    IMAGES {
        int id PK
        int location_id FK
        varchar file_path "NULL = nog uploaden"
        varchar alt_nl
        varchar alt_en
        varchar caption_nl
        varchar caption_en
        varchar source_url "link archiefcollectie"
        int sort_order
    }
    ROUTE_KEYFRAMES {
        int id PK
        decimal time_sec
        decimal lat
        decimal lng
        varchar label
    }
    QUIZ_QUESTIONS {
        int id PK
        int location_id FK "nullable"
        varchar question_nl
        varchar answer1_nl "t/m answer3, ook _en"
        tinyint correct_answer "1-3"
        varchar explanation_nl
        int sort_order
        tinyint is_published
    }
    SETTINGS {
        varchar setting_key PK
        mediumtext setting_value
    }
    USERS {
        int id PK
        varchar username UK
        varchar display_name
        varchar password_hash "bcrypt"
        enum role "beheerder, redacteur"
        tinyint must_change_password
        datetime last_login_at
    }
    LOGIN_ATTEMPTS {
        int id PK
        varchar username
        varchar ip_address
        datetime attempted_at
    }
```

### Tabellen
| Tabel | Doel |
|---|---|
| `locations` | De punten langs de route (bruggen, werven, markten): tekst NL/EN, tijdstip waarop de info verschijnt, plek op de kaart. Volgorde = tijdstip. |
| `images` | Afbeeldingen per punt. `ON DELETE CASCADE`: verwijder je een punt, dan ook de beelden. `file_path = NULL` betekent: archiefbeeld uit het bronmateriaal dat nog geüpload moet worden (wordt niet getoond). |
| `route_keyframes` | IJkpunten: waar is de boot op welk moment (bijv. 54 s = onder de Gaardbrug). |
| `quiz_questions` | Quizvragen met drie antwoorden, optioneel gekoppeld aan een punt (`ON DELETE SET NULL`). |
| `settings` | Teksten en instellingen: titel, intro, colofon (NL/EN), wachtscherm-tijd, standaardtaal, geluid, pad naar de film, lijn van de gracht (`route_shape`, JSON). |
| `users` | CMS-gebruikers met bcrypt-hash en rol. |
| `login_attempts` | Mislukte inlogpogingen per gebruikersnaam + IP (blokkade na 5 in 15 minuten). |

Tweetaligheid is opgelost met kolommen `_nl`/`_en`: eenvoudig voor medewerkers (twee velden naast elkaar) en voor de API. Lege Engelse velden vallen terug op het Nederlands.

## 5. Technologieën en frameworks

| Onderdeel | Keuze | Waarom |
|---|---|---|
| Server-side | **PHP 8.1+** zonder framework | eis van de opdracht; draait op elke hosting; goed te begrijpen en over te dragen |
| Database | **MySQL/MariaDB** via **PDO** | eis; prepared statements tegen SQL-injectie |
| Frontend | **HTML, CSS, vanilla JS (ES-modules)** | geen build-stap of Node.js nodig; snel; volledige controle over toegankelijkheid |
| Kaart | **Leaflet 1.9.4** + **OpenStreetMap** | open source, licht, touch-vriendelijk, geen API-sleutel of kosten (Google Maps 3D vraagt sleutel en betaling) |
| QR-codes | **qrcode-generator 1.4.4** | klein, zonder afhankelijkheden; bezoekers kunnen een archiefbeeld thuis bekijken |
| Geluid | **Web Audio API** | geluidseffecten worden gegenereerd: geen audiobestanden, geen muziek |
| Video | **H.264-MP4**, zonder audiospoor, keyframe elke seconde, `faststart` | werkt in alle browsers incl. Safari/iPad; snel spoelen; de originele film is stom (audiospoor was stil) |
| CMS | **zelfgebouwd** | WordPress is te zwaar en te algemeen voor dit doel; ons CMS toont precies wat medewerkers nodig hebben (tijd uit de video overnemen, plek kiezen op de kaart) |
| Tests | **Playwright** + **axe-core** (alleen ontwikkeling) | automatische end-to-end- en WCAG-tests |

Leaflet en qrcode-generator staan lokaal in `public/assets/vendor/` (geen CDN): sneller, werkt in de tentoonstelling ook met beperkt internet en past binnen de strenge Content-Security-Policy.

## 6. Beveiliging

### Inlogbeveiliging
- Wachtwoorden met `password_hash()` (bcrypt), controle met `password_verify()`; automatisch opnieuw hashen als de standaard sterker wordt.
- Wachtwoordregels: minimaal 10 tekens, letters én cijfers. Nieuwe accounts en resets krijgen een **tijdelijk wachtwoord** dat bij de eerste login **verplicht** moet worden gewijzigd.
- **Brute-force-bescherming**: na 5 mislukte pogingen (per gebruikersnaam + IP) 15 minuten geblokkeerd. Foutmelding verraadt niet of de gebruikersnaam bestaat.
- Sessies: cookie `HttpOnly`, `SameSite=Strict`, `Secure` bij HTTPS, `session.use_strict_mode`, `session_regenerate_id()` na inloggen en wachtwoordwijziging; automatisch uitloggen na 60 minuten inactiviteit; uitloggen alleen via POST + token.
- **Rollen**: redacteur (inhoud) en beheerder (ook gebruikers). Er blijft altijd minstens één beheerder; je kunt jezelf niet verwijderen.

### Inputvalidatie en XSS
- Alle invoer wordt server-side gevalideerd (verplichte velden, lengte, tijdformaat, coördinaten binnen Nederland, URL’s alleen `http(s)`, getallen binnen grenzen).
- Alle output in PHP gaat door `e()` (`htmlspecialchars`). In JavaScript wordt tekst uit het CMS altijd met `textContent` gezet, nooit als HTML.
- **Content-Security-Policy**: `script-src 'self'`, `style-src 'self'`, geen inline scripts of stijlen, `frame-ancestors 'none'`, `object-src 'none'`, `form-action 'self'`. Inhoud voor JavaScript staat in een `application/json`-blok (wordt niet uitgevoerd) met geëscapete `<`, `>`, `&`, quotes.
- **CSRF**: elk formulier heeft een geheim token (`random_bytes(32)`), gecontroleerd met `hash_equals()`.
- Overige headers: `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`, `Referrer-Policy`, `Permissions-Policy`, `Cross-Origin-Opener-Policy`, `Strict-Transport-Security` bij HTTPS. CMS-pagina’s: `Cache-Control: no-store`, `noindex`.

### Uploads
- Controle op uploadfouten en maximale grootte (8 MB afbeelding, 200 MB video).
- Het **echte** bestandstype wordt bepaald met `finfo` en `getimagesize` (niet de extensie).
- Afbeeldingen worden met **GD opnieuw opgeslagen** (max. 2400 px): verwijdert metadata en eventueel verstopte code en houdt de bestanden licht.
- Willekeurige bestandsnamen (`random_bytes`), opgeslagen in `uploads/`, waar via `.htaccess` geen PHP kan worden uitgevoerd. Verwijderen kan alleen binnen `uploads/` (padcontrole met `realpath`).

### Databasebeveiliging
- Uitsluitend **prepared statements** (PDO, `ATTR_EMULATE_PREPARES = false`).
- Een eigen databasegebruiker met alleen rechten op deze database.
- Wachtwoorden en databasegegevens staan in `config/config.php` (buiten de webroot en niet in Git).
- `app/`, `config/`, `database/` en `bin/` liggen buiten de webroot en hebben daarnaast een `Require all denied`-`.htaccess`.
- Fouten worden gelogd met `error_log`; bezoekers en medewerkers zien alleen een begrijpelijke melding.

### Privacy
De webapplicatie verzamelt **geen persoonsgegevens** van bezoekers en zet geen cookies. Het CMS gebruikt alleen een functionele sessiecookie (geen toestemming nodig). Opgeslagen persoonsgegevens: naam, gebruikersnaam en laatste login van medewerkers, en IP-adressen van mislukte inlogpogingen (alleen voor beveiliging; kunnen periodiek worden opgeschoond).

## 7. Functionaliteiten en logica

### 7.1 Film ↔ kaart: waar is de boot?
De gracht is opgeslagen als lijn (`route_shape`, 29 punten uit OpenStreetMap). De **ijkpunten** koppelen een tijd in de film aan een plek, bijvoorbeeld:

| Tijd | Plek |
|---|---|
| 0:04 | onder de Hamburgerbrug (begin film) |
| 0:54 | onder de Gaardbrug |
| 1:44 | onder de Maartensbrug |
| 2:06 | onder de Kalisbrug |
| 2:34 | begin overkluizing Stadhuisbrug |
| 3:02 | einde film, onder het stadhuis |

`route.js` projecteert elk ijkpunt op de lijn (afstand in meters vanaf het begin). Voor tijdstip *t* zoeken we de twee omliggende ijkpunten en interpoleren we lineair de afstand; daarna rekenen we die afstand terug naar een coördinaat en een vaarrichting (voor het draaien van het bootje).

```mermaid
flowchart LR
    T["tijd t in film"] --> K["omliggende ijkpunten<br/>(t1, d1) en (t2, d2)"]
    K --> D["d = d1 + (d2-d1)·(t-t1)/(t2-t1)"]
    D --> P["punt op de gracht op afstand d<br/>+ richting"]
    P --> B["boot verplaatsen,<br/>gevaren route tekenen"]
```

### 7.2 Actief punt en informatie
Punten zijn gesorteerd op `time_start`. Het actieve punt is het laatste punt met `time_start ≤ t`. Verandert het actieve punt, dan: informatiepaneel bijwerken (met korte animatie), marker op de kaart markeren, hoofdstukknop markeren, melding via `aria-live` voor schermlezers en een scheepsbel-geluid.

### 7.3 Varen naar een punt (ffwd / terug)
Tikt de bezoeker op een marker of hoofdstukknop, dan roept `player.sailTo(tijd)` de film naar dat moment:
- **Vooruit**: de film speelt versneld af (`playbackRate` tot 16×) zodat je echt ziet dat je vaart; duur 1,2–3,2 s afhankelijk van de afstand.
- **Achteruit**: browsers kunnen niet achteruit afspelen, dus zetten we de film beeld voor beeld terug (`currentTime` per animatieframe, met easing). De video heeft daarvoor elke seconde een keyframe.
- Tijdens het varen: overlay ‘Je vaart naar …’ en watergeluid. Daarna speelt de film gewoon verder.
- Bij `prefers-reduced-motion` springt de film direct.

```mermaid
sequenceDiagram
    actor Bezoeker
    participant Kaart as map.js
    participant App as app.js
    participant Film as player.js
    Bezoeker->>Kaart: tikt op marker “2”
    Kaart->>App: onSelect(Maartensbrug)
    App->>Film: sailTo(80 s, "2 De Maartensbrug")
    Film-->>App: onSailStart → overlay + watergeluid
    loop elke animatieframe
        App->>Film: tijd?
        App->>Kaart: update(positie boot)
    end
    Film-->>App: onSailEnd → film speelt verder
    App->>App: actief punt = Maartensbrug → info, bel, aria-live
```

### 7.4 Wachtscherm en verversen
- Bij de start en na `idle_timeout` seconden zonder aanraking (standaard 120, instelbaar 30–1800): dialogen sluiten, standaardtaal en -geluid terugzetten, kaart terug naar overzicht, intro tonen. Film en kaart blijven op de achtergrond bewegen (aantrekkelijk op afstand).
- In rust vraagt de app elke 5 minuten `api/content.php` op; is de inhoud anders, dan herlaadt de pagina. Zo zijn CMS-wijzigingen zichtbaar zonder iemand te storen.

### 7.5 Contentbeheer via het CMS
| Onderdeel | Wat kan de medewerker? |
|---|---|
| Punten & afbeeldingen | punt toevoegen/wijzigen/verwijderen/verbergen; titel en tekst NL/EN; tijdstip (‘neem tijd van de video over’ / ‘toon dit moment’); plek kiezen door op de kaart te klikken of de speld te slepen; afbeeldingen uploaden, alt-tekst/bijschrift/archieflink, volgorde ↑↓, verwijderen |
| Vaarroute | ijkpunten toevoegen (tijd uit video + klik op kaart), wijzigen, verwijderen |
| Quiz | vragen met drie antwoorden toevoegen/wijzigen/verwijderen, goede antwoord kiezen, volgorde, zichtbaar ja/nee |
| Teksten & instellingen | titel/ondertitel, intro, colofon (NL/EN), wachtscherm-tijd, standaardtaal, geluid standaard aan/uit, film vervangen of terugzetten |
| Gebruikers (beheerder) | medewerkers toevoegen met tijdelijk wachtwoord, wachtwoord resetten, verwijderen |
| Overzicht | aantallen, lijst van nog te uploaden archiefbeelden en nog te vertalen punten |

```mermaid
flowchart TD
    A["Medewerker opent admin/"] --> B{"Ingelogd?"}
    B -- nee --> L["login.php"] --> C{"Wachtwoord goed<br/>en niet geblokkeerd?"}
    C -- nee --> L
    C -- ja --> D{"Tijdelijk<br/>wachtwoord?"}
    D -- ja --> E["account.php: eigen wachtwoord kiezen"] --> F
    D -- nee --> F["Overzicht"]
    B -- ja --> F
    F --> G["Formulier invullen"] --> H["POST + CSRF-token"]
    H --> I{"Geldig?"}
    I -- nee --> J["Foutoverzicht + fouten bij de velden"] --> G
    I -- ja --> K["Opslaan (prepared statement)"] --> M["Redirect + melding ‘opgeslagen’"]
    M --> N["App haalt nieuwe inhoud op<br/>zodra het scherm in rust is"]
```

### 7.6 Responsiviteit
- `html { font-size: clamp(16px, 0.55vw + 9px, 26px) }`: alles in `rem`, dus op een groot digibord automatisch groter.
- ≥ 1200 px liggend: **drie kolommen** (film | hoge kaart | informatie). De gracht loopt noord-zuid; een hoge kaart toont de hele route op een dichtbij zoomniveau.
- 960–1200 px liggend: film links, kaart en informatie rechts onder elkaar.
- Staand en smal: alles onder elkaar, pagina scrolt; werkt tot 320 px breed (400% zoom).

### 7.7 Toegankelijkheid (WCAG 2.1 AA)
- Semantische HTML, koppen in logische volgorde, landmarks, `lang` wisselt mee met de taal (ook `lang="en"` op Engelse knoppen).
- Native `<dialog>` voor pop-ups (focus wordt vastgehouden, Escape sluit).
- Alle bediening met **toetsenbord**: knoppen, schuifje (met `aria-valuetext` ‘1 minuut 20 seconden van 3 minuten, 2 De Maartensbrug’), kaartmarkers (Tab + Enter/spatie), zoom in de lightbox (+ / − / 0 / pijltjes).
- **Geen hover**: alles werkt met één tik. Aanraakdoelen ≥ 44×44 px.
- **Contrast** ≥ 4,5:1 (paars #010044 op wit 17:1; donkere varianten van groen/rood voor tekst). Groenbeige alleen voor accenten of op paars.
- Goed/fout in de quiz met **tekst en symbool**, niet alleen kleur.
- Film: stomme film; een tekstbeschrijving (`aria-describedby`) en de informatieteksten vormen het tekstalternatief. Pauzeerknop voor alle bewegende inhoud.
- `aria-live` meldt nieuwe plekken; afbeeldingen hebben alt-teksten (verplicht in het CMS).
- `prefers-reduced-motion`: animaties uit, varen springt direct.

## 8. Gebruikersinterfaces

### Webapplicatie (digibord, 1920×1080)

```
┌──────────────────────────────────────────────────────────────────────────────┐
│ HET////  Ontmoet de Oudegracht            [English][Geluid][Quiz][Uitleg][Colofon] │
│ UTRECHTS Vaar mee door de Oudegracht van 1929                                 │
├────────────────────────────────┬───────────────┬─────────────────────────────┤
│ (2) De Maartensbrug     [1929] │ /// Waar vaar │ JE VAART NU LANGS           │
│                                │ je? [Volg de  │ (2) De Maartensbrug         │
│            FILM 1929           │      boot]    │                             │
│      (slepen = varen,          │   (5)         │ Tekst uit het bronmateriaal │
│       tikken = pauze)          │   (3)  KAART  │ …                           │
│                                │  (2a)         │                             │
│    ◀ Sleep over de film ▶      │  (2)⛵        │ [beeld][beeld][beeld] 🔍    │
├────────────────────────────────┤  (1c) (1b)    │                             │
│ («) (❚❚) (») ●━━━━━━|━|━━ 1:27 │   (1a) (1)    │                             │
├────────────────────────────────┤   (Start)     │ [‹ Vorige plek] [Volgende ›]│
│ Vaar naar: (Start)(1)(1a)(1b)… │ Tik op een nr │                             │
└────────────────────────────────┴───────────────┴─────────────────────────────┘
```

Pop-ups: **intro/wachtscherm** (titel, uitleg, drie stappen, ‘Start de vaartocht’, ‘In English’), **colofon** (logo, tekst), **quiz** (vraag, drie grote antwoordknoppen A/B/C, feedback, score), **lightbox** (zoombare afbeelding, bijschrift, QR-code, vorige/volgende).

Gerealiseerd (screenshots in `docs/img/`):

| Intro / wachtscherm | Hoofdscherm |
|---|---|
| ![Intro](img/app-intro.png) | ![Hoofdscherm](img/app-hoofdscherm.png) |

### CMS
Paarse kopbalk met logo en menu (Overzicht, Punten & afbeeldingen, Vaarroute, Quiz, Teksten & instellingen, Gebruikers), daaronder een smalle inhoudskolom met kaarten (`card`). Formulieren hebben labels boven de velden, hulpteksten, Nederlands en Engels naast elkaar, een foutoverzicht bovenaan met links naar de velden, en één duidelijke primaire knop.

![CMS – punt bewerken](img/cms-punt-bewerken.png)

## 9. Testplan

### Teststrategie
| Soort | Hoe | Wanneer |
|---|---|---|
| Functioneel | Automatische end-to-end-tests (Playwright) voor app en CMS, zie `tests/e2e.mjs` | bij elke grote wijziging |
| Toegankelijkheid | axe-core (WCAG 2.0/2.1 A + AA) op alle schermen en dialogen; toetsenbordtest; schermlezer (NVDA/VoiceOver) | automatisch + handmatig week 3–4 |
| Responsiviteit | screenshots en overflowcontrole op digibord (HD en 4K), iPad liggend/staand, laptop, telefoon, 320 px | automatisch |
| Browsers/apparaten | Chrome, Edge, Firefox, Safari; iPad, Android-tablet, digibord op school | handmatig week 4 |
| Beveiliging | XSS-invoer, rare tekens/quotes/HTML, lege velden, nep-uploads, CSRF zonder token, brute force, toegang zonder login en met verkeerde rol, beveiligingsheaders | automatisch + handmatig |
| Performance | laadtijd < 4 s, vloeiend spoelen, videobestand ≤ 20 MB | automatisch + handmatig |
| Gebruikerstest | families/klasgenoten (app), niet-technische testpersoon (CMS), format ‘Gebruikerstest’ | week 4 |

### Belangrijkste testgevallen
Zie het [testrapport](06-testrapport.md) voor de volledige lijst met resultaten (o.a. A01–A24 voor de app, C01–C23 voor het CMS, R-tests voor responsiviteit).
