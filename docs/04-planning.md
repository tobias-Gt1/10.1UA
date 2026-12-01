# Planning – ‘Ontmoet de Oudegracht’

We werken in **sprints van één week** (zie [Plan van Aanpak](02-plan-van-aanpak.md#5-projectaanpak-en-werkmethode)). De backlog staat hieronder; bijwerken doen we op het **GitHub Projects-bord** van deze repository (kolommen *Backlog → To do → Bezig → Review → Klaar*). Dit document is de momentopname die bij de oplevering hoort.

> Bord aanmaken: GitHub → tab **Projects** → *New project* → *Board*. Voeg per regel uit de backlog een item toe (of zet ze als issue in de repository) en zet de status zoals hieronder.

## Overzicht (Gantt)

```mermaid
gantt
    title Ontmoet de Oudegracht – november/december 2026
    dateFormat  YYYY-MM-DD
    axisFormat  %d %b
    section Sprint 1 – Oriëntatie & ontwerp
    Kick-off, film bekijken, brainstorm       :done, s1a, 2026-11-09, 2d
    Toelichting Ellen Blom (wo 11 nov)        :milestone, done, m1, 2026-11-11, 0d
    Debriefing + vragen                       :done, s1b, 2026-11-11, 3d
    Plan van aanpak, offerte, planning        :done, s1c, 2026-11-12, 4d
    section Sprint 2 – Ontwerp & basis
    Technisch ontwerp + wireframes            :done, s2a, 2026-11-16, 3d
    Database, installatie, content-API        :done, s2b, 2026-11-17, 3d
    Film + bediening, kaart met route         :done, s2c, 2026-11-18, 3d
    section Sprint 3 – Bouwen
    Info, beelden, lightbox, varen naar       :done, s3a, 2026-11-23, 2d
    CMS: login, punten, beelden, route        :done, s3b, 2026-11-23, 3d
    Wensen: taal, geluid, quiz, animaties     :done, s3c, 2026-11-24, 2d
    Automatische tests + toegankelijkheid     :done, s3d, 2026-11-24, 3d
    Feature freeze                            :milestone, m2, 2026-11-27, 0d
    section Sprint 4 – Testen & opleveren
    Archiefbeelden uploaden (CMS)             :s4a, 2026-11-30, 2d
    Testen op digibord, iPad, Android         :s4b, 2026-11-30, 3d
    Gebruikerstest app + CMS                  :s4c, 2026-12-01, 2d
    Verbeteren n.a.v. tests                   :s4d, 2026-12-02, 3d
    Online zetten (HTTPS)                     :s4e, 2026-12-03, 1d
    Demonstratievideo + presentatie           :s4f, 2026-12-02, 3d
    section Sprint 5
    Eindpresentatie HUA (ma 7 dec 10:00)      :milestone, m3, 2026-12-07, 0d
```

## Backlog

Prioriteit volgens MoSCoW (M = must, S = should, C = could). Status per 24 november 2026.

### Sprint 1 – Oriëntatie en ontwerp (9–13 november)
| # | Taak | Prio | Wie | Status |
|---|---|---|---|---|
| 1 | Kick-off, film samen bekijken, brainstorm uitwerkingen | M | samen | ✅ klaar |
| 2 | Vragen voorbereiden voor Ellen Blom (11 nov) | M | samen | ✅ klaar |
| 3 | Debriefing schrijven | M | samen | ✅ klaar |
| 4 | Huisstijl (manual + website) en toegankelijkheid onderzoeken | M | Valerio | ✅ klaar |
| 5 | Plan van aanpak, planning en offerte | M | Tobias | ✅ klaar |
| 6 | Git-repository met `docs/` en `src/`, doorgeven aan docent | M | Tobias | ✅ klaar |

### Sprint 2 – Ontwerp en basis (16–20 november)
| # | Taak | Prio | Wie | Status |
|---|---|---|---|---|
| 7 | Technisch ontwerp: architectuur, datamodel, wireframes | M | samen | ✅ klaar |
| 8 | Film omzetten (H.264, keyframes, zonder stil audiospoor), bruggen/tijden in de film bepalen | M | Valerio | ✅ klaar |
| 9 | Coördinaten bruggen en grachtlijn (OpenStreetMap) | M | Tobias | ✅ klaar |
| 10 | Database-schema, startinhoud (teksten bronmateriaal + EN), installatiescript | M | Tobias | ✅ klaar |
| 11 | App-pagina, huisstijl, logo uit huisstijlmanual | M | Valerio | ✅ klaar |
| 12 | Film met bediening (play/pauze, ±10 s, tijdlijn met punten, slepen) | M | Valerio | ✅ klaar |
| 13 | Kaart met route, punten en live meevarende boot | M | Valerio | ✅ klaar |

### Sprint 3 – Bouwen (23–27 november)
| # | Taak | Prio | Wie | Status |
|---|---|---|---|---|
| 14 | Informatiepaneel per plek, actief punt volgen | M | Valerio | ✅ klaar |
| 15 | Varen naar een punt (versneld vooruit / terugspoelen) | M | Valerio | ✅ klaar |
| 16 | Intro-pop-up + wachtscherm na inactiviteit | M | Valerio | ✅ klaar |
| 17 | Colofon-pop-up met logo | M | Valerio | ✅ klaar |
| 18 | Afbeeldingen vergroten/zoomen (lightbox) + QR naar archief | M | Valerio | ✅ klaar |
| 19 | CMS: inloggen, rollen, wachtwoord wijzigen, brute-force-blokkade | M | Tobias | ✅ klaar |
| 20 | CMS: punten (tekst, tijd uit video, plek op kaart) | M | Tobias | ✅ klaar |
| 21 | CMS: afbeeldingen uploaden, volgorde, verwijderen | M | Tobias | ✅ klaar |
| 22 | CMS: vaarroute (ijkpunten), teksten & instellingen, gebruikers | M | Tobias | ✅ klaar |
| 23 | Nederlands/Engels | S | Valerio | ✅ klaar |
| 24 | Geluidseffecten (geen muziek) + geluid aan/uit | S | Valerio | ✅ klaar |
| 25 | Quiz (+ beheer in CMS) | C | Tobias | ✅ klaar |
| 26 | Animaties (ondersteunend), reduced motion | S | Valerio | ✅ klaar |
| 27 | Automatische tests (Playwright) + axe-toegankelijkheidstests | M | samen | ✅ klaar |
| 28 | Handleiding voor medewerkers in het CMS | S | Tobias | ✅ klaar |

### Sprint 4 – Testen en opleveren (30 november – 4 december)
| # | Taak | Prio | Wie | Status |
|---|---|---|---|---|
| 29 | Archiefbeelden uit de beeldbank downloaden en via het CMS uploaden (22 beelden) | M | samen | ☐ to do |
| 30 | Testen op het digibord op school, iPad, Android-tablet, Safari/Firefox/Edge | M | samen | ☐ to do |
| 31 | Schermlezertest (NVDA / VoiceOver) en toetsenbordtest | M | Valerio | ☐ to do |
| 32 | Gebruikerstest app (families/klasgenoten) en CMS (niet-technische persoon) | M | samen | ☐ to do |
| 33 | Verbeteringen n.a.v. tests; testrapport bijwerken | M | samen | ☐ to do |
| 34 | Online zetten op server met HTTPS; beheerdersaccount voor HUA | M | Tobias | ☐ to do |
| 35 | W3C-validatie en securityheaders.com op de online versie | S | Tobias | ☐ to do |
| 36 | Demonstratievideo (app + CMS) opnemen en monteren | M | samen | ☐ to do |
| 37 | Eindpresentatie maken en oefenen | M | samen | ☐ to do |

### Sprint 5 – Presentatie (7 december)
| # | Taak | Prio | Wie | Status |
|---|---|---|---|---|
| 38 | Eindpresentatie bij Het Utrechts Archief, 10:00–12:00 | M | samen | ☐ to do |
| 39 | Evaluatie en reflectie | M | samen | ☐ to do |

## Scrum-ritme
| Moment | Wanneer | Duur |
|---|---|---|
| Sprintplanning | maandag, begin les | 15 min |
| Daily stand-up | begin van elke programmeerles | 5 min |
| Sprintreview (demo aan docent) | vrijdag | 15 min |
| Retrospective | vrijdag | 10 min |
