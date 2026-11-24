# Logboek – team Grachtgenoten

Dit logboek vult de [commitgeschiedenis](https://github.com/tobias-gt1/10.1ua/commits) aan. Elke werkdag: wat is er gedaan, door wie, wat liep er mis en wat is de volgende stap.

> **AI-gebruik** (toegestaan volgens de opdracht): bij het bouwen van de applicatie, het CMS, de tests en het uitwerken van de documenten is gebruikgemaakt van een AI-assistent (Claude Code). Wij hebben de uitkomsten gecontroleerd, getest en waar nodig aangepast, en kunnen alle onderdelen zelf uitleggen.

| Datum | Wie | Activiteit | Problemen / beslissingen | Volgende stap |
|---|---|---|---|---|
| ma 9 nov | Tobias, Valerio | Kick-off module; film samen bekeken; brainstorm over mogelijke uitwerkingen | | Vragen voor Ellen voorbereiden |
| di 10 nov | Tobias | Git-repository aangemaakt (`Initial commit`) | | Repository doorgeven aan docent |
| wo 11 nov | Tobias, Valerio | Toelichting door Ellen Blom (HUA), vragen gesteld (Q&A in de debriefing) | Open vragen genoteerd: CMS-onderdelen, bronmateriaal, verwachtingen presentatie | Debriefing schrijven |
| di 17 nov | Tobias, Valerio | Eerste versie debriefing (commit `Voorbereiding`) | | Plan van aanpak en ontwerp |
| di 24 nov | | Opdracht en alle bijlagen opnieuw doorgenomen (briefing, bronmateriaal, huisstijlmanual, presentaties, rubrics en leerdoelen) | Debriefing uitgebreid met MoSCoW, doelgroep en nieuwe vragen (o.a. ontbrekend nummer 4 en tekst bij 1b/1c) | |
| di 24 nov | | Film geanalyseerd (bruggen per tijdstip), omgezet naar H.264 zonder stil audiospoor; filmstills per plek | Audiospoor bleek volledig stil (−91 dB): weggelaten | |
| di 24 nov | | Coördinaten van de bruggen en de grachtlijn uit OpenStreetMap gehaald | Bezembrug ligt ná de Stadhuisbrug; film begint onder de Hamburgerbrug | Vraag aan Ellen over de route |
| di 24 nov | | Database, installatiescript en startinhoud (teksten bronmateriaal + Engelse vertaling, quiz) | Archiefbeelden konden niet automatisch worden gedownload (beveiliging beeldbank): als ‘nog uploaden’ in het CMS gezet | Beelden handmatig downloaden en uploaden |
| di 24 nov | | Webapplicatie gebouwd: film, live kaart, varen naar punten, info, lightbox, intro/wachtscherm, colofon, NL/EN, geluid, quiz | Logo als vector uit de huisstijlmanual gehaald | |
| di 24 nov | | CMS gebouwd: inloggen/rollen, punten, afbeeldingen, vaarroute, quiz, instellingen, gebruikers, handleiding | | |
| di 24 nov | | Automatische tests (Playwright + axe) geschreven en uitgevoerd: 53/53 geslaagd na verbeteringen | Zie testrapport §6: o.a. kaartindeling naar 3 kolommen, grotere kaartnummers, dev-server met Range en workers | |
| di 24 nov | | Plan van aanpak, technisch ontwerp, planning, offerte, testrapport, demonstratievideo (ruwe versie) | | Feature freeze vr 27 nov |
| | | | | |
| | | | | |
| | | | | |

## Nog te doen (zie [planning](04-planning.md), sprint 4)
- Archiefbeelden uploaden via het CMS
- Testen op het digibord, iPad en Android; schermlezertest; gebruikerstests
- Online zetten (HTTPS) en online controles (W3C, securityheaders.com)
- Demonstratievideo afmaken (eventueel met ingesproken uitleg) en presentatie oefenen
