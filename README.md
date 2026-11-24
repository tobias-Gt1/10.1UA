# Ontmoet de Oudegracht – Het Utrechts Archief

Interactieve webapplicatie + CMS voor de tentoonstelling **‘Ontmoet de Oudegracht’** (maart 2027, 900 jaar Oudegracht) van Het Utrechts Archief.
Module 6.1 Web Development, Grafisch Lyceum Utrecht, 2026–2027.

Bezoekers varen mee met een filmopname uit **1929**, gemaakt vanaf een boot op de Oudegracht van de Gaardbrug tot onder het stadhuis. Naast de film loopt een **interactieve kaart live mee**: je ziet waar de boot is, bij elke brug en werf verschijnt informatie met beelden uit het archief, en met één tik op de kaart **vaar je naar een ander punt** (vooruit of achteruit). Medewerkers beheren alles zelf in een eenvoudig **CMS**.

![Hoofdscherm op het digibord](docs/img/app-hoofdscherm.png)

## Team

| | |
|---|---|
| **Teamnaam** | Grachtgenoten |
| **Teamleden** | Tobias, Valerio |
| **Opdrachtgever** | Het Utrechts Archief – Ellen Blom (educator) |
| **Eindpresentatie** | maandag 7 december 2026, 10:00–12:00, auditorium Het Utrechts Archief, Hamburgerstraat 28, Utrecht |

Rolverdeling: zie het [Plan van Aanpak](docs/02-plan-van-aanpak.md#7-taken-en-rollen).

## Wat zit erin?

**Webapplicatie (digibord / touchscreen)**
- Film uit 1929 als basis, met grote touch-bediening: afspelen/pauzeren, 10 s terug/vooruit, tijdlijn met de punten, **slepen over de film** om te varen
- **Interactieve kaart** (OpenStreetMap) die live meeloopt: varende boot, al gevaren route, genummerde punten; tik op een punt om er **naartoe te varen** (versneld vooruit of terugspoelend)
- Informatie per plek (brug, werf, markt) met tekst uit het bronmateriaal en afbeeldingen; afbeeldingen **vergroten en inzoomen** (knijpen, dubbeltikken, knoppen) met QR-code naar het beeld in de archiefcollectie
- **Introductie-pop-up** bij de start, die ook dient als **wachtscherm**: de film en kaart blijven op de achtergrond bewegen, zodat het scherm ook van afstand aantrekkelijk is; na een instelbare tijd zonder aanraking gaat de app vanzelf terug
- **Logo** van Het Utrechts Archief en een **colofon**-pop-up (archief, applicatie, makers, bronnen)
- Wensen: **Nederlands én Engels**, **geluidseffecten** (geen muziek: scheepsbel, water, tikjes), **quiz** voor families, mini-map/positie-indicator, ondersteunende **animaties** (uit bij ‘verminderde beweging’)
- **WCAG 2.1 AA**: toetsenbord, schermlezer, contrast, grote aanraakdoelen, geen hover-afhankelijkheid, werkt bij 400% zoom

**CMS voor medewerkers** (`/admin/`)
- Punten beheren: titel en tekst (NL/EN), tijdstip in de film (‘neem tijd van de video over’), plek kiezen door op de kaart te klikken, zichtbaar ja/nee
- Afbeeldingen uploaden, beschrijven (alt-tekst, bijschrift, archieflink), volgorde wijzigen, verwijderen
- Vaarroute (ijkpunten: waar is de boot op welk moment), quizvragen, teksten (intro, colofon), standaardtaal, geluid, wachtscherm-tijd, film vervangen
- Gebruikers met rollen (beheerder/redacteur), verplicht eigen wachtwoord, blokkade na 5 mislukte inlogpogingen
- Ingebouwde [handleiding voor medewerkers](src/public/admin/help.php)

## Techniek

PHP 8.1+ en MySQL/MariaDB, HTML/CSS en vanilla JavaScript (ES-modules) — geen Node.js of build-stap nodig op de server. Kaart met [Leaflet](https://leafletjs.com/) en OpenStreetMap, QR-codes met qrcode-generator (beide lokaal meegeleverd). Zie het [Technisch Ontwerp](docs/03-technisch-ontwerp.md).

## Mappenstructuur

```
├── README.md
├── docs/                  documentatie (debriefing, PvA, TO, planning, offerte, testrapport, logboek)
│   ├── bronnen/           briefing, bronmateriaal en huisstijlmanual van Het Utrechts Archief
│   └── img/               screenshots
├── src/                   broncode
│   ├── app/               PHP-klassen en hulpfuncties (niet via het web bereikbaar)
│   ├── bin/install.php    installeert de database
│   ├── config/            config.example.php → kopieer naar config.php
│   ├── database/          schema.sql en seed.sql (startinhoud)
│   ├── dev-router.php     router voor de PHP-ontwikkelserver (video-spoelen)
│   └── public/            webroot: index.php (app), admin/ (CMS), api/, assets/, uploads/
└── tests/                 automatische end-to-end- en toegankelijkheidstests
```

## Installeren

**Eisen:** PHP 8.1 of hoger met `pdo_mysql`, `gd` en `fileinfo`; MySQL 8 of MariaDB 10.4+; Apache (of Nginx) met HTTPS.

1. Maak een database en databasegebruiker aan (utf8mb4).
2. Kopieer `src/config/config.example.php` naar `src/config/config.php` en vul de databasegegevens in.
3. Installeer de tabellen en de startinhoud:
   ```bash
   cd src
   php bin/install.php
   ```
   Geen opdrachtregel? Importeer `src/database/schema.sql` en daarna `src/database/seed.sql` via phpMyAdmin.
4. Laat de webroot (DocumentRoot) van de site naar `src/public` wijzen. De map `src/public/uploads` moet schrijfbaar zijn voor de webserver.
5. Open `/admin/` en log in met gebruikersnaam **`beheerder`** en wachtwoord **`Oudegracht1929!`**. Je moet direct een eigen wachtwoord kiezen.
6. Upload in het CMS de archiefbeelden uit het bronmateriaal (het dashboard toont welke nog ontbreken).

**Op het digibord:** open de site in een browser in kiosk-/volledig-schermmodus (bijv. Chrome met `--kiosk`). De app ververst zichzelf als er in het CMS iets is gewijzigd en niemand het scherm gebruikt.

### Lokaal ontwikkelen

```bash
cd src
DB_PASS=jouw-wachtwoord php bin/install.php
PHP_CLI_SERVER_WORKERS=4 DB_PASS=jouw-wachtwoord php -S localhost:8000 -t public dev-router.php
```

Open http://localhost:8000 (app) en http://localhost:8000/admin/ (CMS). De `dev-router.php` is nodig omdat de ingebouwde PHP-server zelf niet kan spoelen in video’s (geen HTTP Range); `PHP_CLI_SERVER_WORKERS` zorgt dat de video andere verzoeken niet blokkeert.

### Tests

```bash
cd src && php bin/install.php --fresh          # schone database
cd ../tests && npm install && npm test         # app en CMS moeten draaien op :8080
```

Resultaten en screenshots komen in `tests/results/`. Zie het [testrapport](docs/06-testrapport.md).

## Documentatie

| Document | |
|---|---|
| [Debriefing](docs/01-debriefing.md) | herformulering van de opdracht, eisen en wensen, vragen |
| [Plan van Aanpak](docs/02-plan-van-aanpak.md) | doelen, aanpak (Scrum), rollen, risico’s |
| [Technisch Ontwerp](docs/03-technisch-ontwerp.md) | architectuur, datamodel, beveiliging, UI, testplan |
| [Planning](docs/04-planning.md) | sprints en backlog |
| [Offerte](docs/05-offerte.md) | prijsopgave |
| [Testrapport](docs/06-testrapport.md) | testplan en resultaten |
| [Logboek](docs/07-logboek.md) | voortgang (aanvulling op de commitgeschiedenis) |
| [Presentatie & demo](docs/08-presentatie-en-demo.md) | opbouw eindpresentatie en draaiboek demonstratievideo |

## Bronnen en rechten

- Film: fragment uit ‘Utrecht, zooals u het niet kent’ (Polygoon, 1929), collectie Het Utrechts Archief.
- Teksten en archiefbeelden: bronmateriaal Het Utrechts Archief.
- Logo en huisstijl: Het Utrechts Archief (huisstijlmanual).
- Kaartgegevens: © OpenStreetMap-bijdragers. Leaflet (BSD-2), qrcode-generator (MIT).
