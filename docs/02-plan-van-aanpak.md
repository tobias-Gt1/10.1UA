# Plan van Aanpak – ‘Ontmoet de Oudegracht’

**Team:** Grachtgenoten (Tobias, Valerio) · **Opdrachtgever:** Het Utrechts Archief, Ellen Blom · **Versie:** 1.1, november 2026

## 1. Inleiding

### Beschrijving van de opdracht
Het Utrechts Archief (HUA) vraagt een interactieve webapplicatie voor de tentoonstelling ‘Ontmoet de Oudegracht’ (maart 2027). De basis is een filmopname uit 1929, gemaakt vanaf een varende boot op de Oudegracht. Naast de film loopt een interactieve kaart mee; bij punten langs de gracht verschijnt informatie met archiefbeelden. Bezoekers kunnen op de kaart een punt kiezen en ernaartoe ‘varen’. De applicatie draait op een groot digibord met touch. Daarnaast bouwen we een CMS waarmee medewerkers de inhoud beheren.

### Achtergrond
HUA is het geheugen van stad en provincie Utrecht. In 2027 bestaat de Oudegracht 900 jaar. De tentoonstelling wil bezoekers met nieuwe ogen naar de Oudegracht laten kijken: hoe veranderde de gracht, wat betekenden de werven en werfkelders, en hoe blijft de plek veranderen. Een bijzondere bron daarvoor is de film uit 1929.

### Doelstelling van de opdrachtgever
‘Bezoekers – vooral families – beleven op een speelse, toegankelijke manier hoe de Oudegracht er in 1929 uitzag en ontdekken met bronnen uit het archief de verhalen achter de bruggen en werven.’

## 2. Doelgroep
- **Families** in alle samenstellingen: kinderen (± 8+ jaar lezen zelf mee), ouders, grootouders; Nederlandstalig en anderstalig.
- Wisselende digitale vaardigheid; geen uitleg vooraf, staand voor een groot scherm, vaak met meerdere mensen tegelijk kijkend.
- Ook bezoekers met een beperking (slechtziend, motorisch, kleurenblind, schermlezer bij thuisgebruik).

**Keuzes die hieruit volgen:** grote aanraakdoelen en tekst, korte teksten in eenvoudige taal, alles met één tik bereikbaar, geen hover, duidelijke iconen met tekst, uitleg-pop-up bij de start, Engelse vertaling, aantrekkelijk ‘wachtscherm’ dat ook van afstand werkt, quiz als speels element.

## 3. Projectdoelen en randvoorwaarden

### SMART-doelen
1. **Uiterlijk vrijdag 4 december 2026** staat een werkende webapplicatie online waarin alle 9 punten uit het bronmateriaal met tekst en beeld op het juiste moment in de film verschijnen.
2. De boot op de kaart loopt synchroon met de film; tikken op een punt brengt de film **binnen 4 seconden** naar dat punt.
3. Het CMS laat een medewerker zonder technische kennis **binnen 5 minuten** een tekst wijzigen en een afbeelding uploaden (gebruikerstest met minimaal 2 testpersonen in week 4).
4. De automatische toegankelijkheidstest (axe-core, WCAG 2.1 A/AA) geeft **0 overtredingen** op alle schermen van app en CMS.
5. De applicatie laadt **binnen 4 seconden** en werkt op digibord (1920×1080 en 4K), iPad (staand/liggend), laptop en telefoon zonder horizontaal scrollen.

### Randvoorwaarden
- Webtechniek; server met **PHP en MySQL**, zonder Node.js-backend.
- Huisstijl van HUA; logo en colofon in de applicatie.
- WCAG 2.1 AA; volledig bedienbaar met touch, geen mouseover.
- Werken tijdens de programmeerlessen volgens rooster; dagelijks committen en pushen naar Git.
- Opleveren op maandag 7 december 2026.

## 4. Eisen en wensen
Volledig uitgewerkt in de [debriefing](01-debriefing.md#4-eisen-en-wensen-moscow). Samengevat:

| Eisen (must) | Wensen (should/could) |
|---|---|
| Film als basis | Meerdere talen (NL/EN) |
| Kaart die live meeloopt | Geluidseffecten, geen muziek |
| Info + archiefbeelden per plek | Mini-map / positie-indicator |
| Punt aantikken → ernaartoe varen | Ondersteunende animaties |
| Digibord, touch, geen hover, responsive | Quiz of game |
| Intro-pop-up, aantrekkelijk zonder interactie | (Google Maps 3D – niet gekozen) |
| Logo + colofon-pop-up, huisstijl | |
| WCAG 2.1 AA | |
| Gebruiksvriendelijk CMS (PHP/MySQL) | |

## 5. Projectaanpak en werkmethode

### Fasering
1. **Oriëntatie** (week 1): kick-off, film bekijken, brainstorm, briefing door Ellen, debriefing, vragen.
2. **Ontwerp** (week 1–2): plan van aanpak, technisch ontwerp (architectuur, datamodel, wireframes), offerte, planning.
3. **Bouw** (week 2–3): webapplicatie en CMS in korte iteraties.
4. **Testen en verbeteren** (week 3–4): automatische tests, toegankelijkheid, devices, gebruikerstest, verbeteren.
5. **Oplevering** (week 4–5): online zetten, handleiding, demonstratievideo, presentatie op 7 december.

### Werkmethode: Scrum (aangepast aan een duo)
- **Sprints van één week** (maandag t/m vrijdag), vier sprints.
- **Sprintplanning** op maandag aan het begin van de les (15 min): taken uit de backlog kiezen.
- **Daily stand-up** aan het begin van elke programmeerles (5 min): wat heb ik gedaan, wat ga ik doen, wat houdt me tegen?
- **Sprintreview** op vrijdag: werkende versie aan elkaar en aan de docent laten zien.
- **Retrospective** op vrijdag (10 min): wat ging goed, wat kan beter?
- **Backlog en bord**: GitHub Projects (kolommen *Backlog – To do – Bezig – Review – Klaar*); zie [planning](04-planning.md).
- **Product owner**: de opdrachtgever (Ellen Blom) bepaalt prioriteiten; binnen het team bewaakt Tobias de backlog.
- **Scrum master**: Valerio (bewaakt stand-ups, planning en obstakels).

## 6. Planning
De gedetailleerde planning per sprint staat in [04-planning.md](04-planning.md). Mijlpalen:

| Datum | Mijlpaal |
|---|---|
| ma 9 nov | Kick-off project |
| wo 11 nov | Toelichting door Ellen Blom (HUA), vragen stellen |
| vr 13 nov | Debriefing, plan van aanpak, offerte klaar |
| vr 20 nov | Technisch ontwerp klaar; eerste versie video + kaart |
| vr 27 nov | Webapplicatie en CMS functioneel compleet (feature freeze) |
| vr 4 dec | Getest en verbeterd, online, demonstratievideo klaar |
| ma 7 dec | Eindpresentatie bij Het Utrechts Archief, 10:00–12:00 |

## 7. Taken en rollen

| Teamlid | Rol | Verantwoordelijk voor |
|---|---|---|
| **Valerio** | Scrum master, frontend-lead | Webapplicatie: film en bediening, kaart, informatiepaneel, lightbox, toegankelijkheid, vormgeving in huisstijl |
| **Tobias** | Backlog-eigenaar, backend-lead | CMS, database en API, beveiliging, installatie en hosting, content invoeren |
| **Samen** | | Debriefing, technisch ontwerp, testen en testrapport, demonstratievideo, presentatie, logboek |

We reviewen elkaars code voordat iets naar de hoofdbranch gaat, zodat we allebei het hele product kunnen uitleggen tijdens de presentatie.

## 8. Risicoanalyse

| Risico | Kans | Impact | Maatregel |
|---|---|---|---|
| Film en kaart lopen niet synchroon (positie van de boot klopt niet) | middel | hoog | Bruggen als ijkpunten gebruiken; ijkpunten instelbaar in het CMS, zodat HUA ze zelf kan bijstellen |
| Video spoelt niet goed op iPad/digibord (formaat, codec) | middel | hoog | Video omzetten naar H.264-MP4 met ‘faststart’ en korte keyframe-afstand; testen op Safari en Chrome |
| Archiefbeelden niet tijdig in goede resolutie | hoog | middel | Filmstills als tijdelijke beelden; archiefbeelden later uploaden via het CMS; vragen aan HUA |
| Geen internet bij het digibord (kaarttegels laden niet) | laag | middel | Route en punten werken ook zonder tegels; bibliotheken lokaal, geen CDN |
| Tijdsdruk (vier weken, ook andere vakken) | hoog | hoog | Must-haves eerst (MoSCoW), wensen pas na feature freeze-check; wekelijkse review |
| PHP/MySQL-versie op de server wijkt af | middel | middel | Alleen standaard-PHP (8.1+) en PDO; installatiescript en SQL-bestanden voor phpMyAdmin |
| Toegankelijkheid pas aan het eind getest | middel | hoog | Vanaf de eerste versie automatisch testen met axe-core; toetsenbord-check per feature |
| Opdrachtgever voegt nieuwe eisen toe | middel | middel | Debriefing laten bevestigen; nieuwe wensen op de backlog en bespreken bij de review |
| Teamlid ziek of afwezig | laag | hoog | Dagelijks pushen, code reviews, documentatie in de repository |
| Beveiligingslek in het CMS (XSS, SQL-injectie) | laag | hoog | Prepared statements, output-escaping, CSRF-tokens, CSP; securitytests in het testplan |

## 9. Test- en opleverplan

### Testen
- **Automatisch** (bij elke grote wijziging): end-to-end-tests met Playwright voor app en CMS, toegankelijkheid met axe-core, responsive screenshots op zes schermformaten.
- **Handmatig**: toetsenbord en schermlezer (NVDA/VoiceOver), touch op een tablet, digibord in school.
- **Beveiliging**: XSS-invoer, rare tekens, lege velden, nep-uploads, CSRF, brute force, beveiligingsheaders.
- **Gebruikerstest**: families/klasgenoten (app) en een niet-technische testpersoon (CMS), met het format ‘Gebruikerstest’.
- Resultaten in het [testrapport](06-testrapport.md).

### Oplevering
- Applicatie online op de server (HTTPS), database geïnstalleerd, beheerdersaccount aangemaakt.
- README met installatie-instructies en een handleiding voor medewerkers in het CMS.
- Demonstratievideo van app en CMS.
- Eindpresentatie op 7 december bij HUA, met live demo op het digibord.
- Na oplevering: korte uitleg van het CMS aan Ellen Blom; overdracht van de repository.
