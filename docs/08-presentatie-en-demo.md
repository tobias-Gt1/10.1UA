# Eindpresentatie en demonstratievideo

**Maandag 7 december 2026, 10:00–12:00 – auditorium Het Utrechts Archief, Hamburgerstraat 28, Utrecht**

## Demonstratievideo
[`docs/demo/demonstratievideo.mp4`](demo/demonstratievideo.mp4) (2:16, 1600×900, met ondertiteling) laat de webapplicatie en het CMS zien. De video is automatisch opgenomen met `tests/demo.mjs` en kan opnieuw worden gemaakt na wijzigingen:

```bash
cd src && php bin/install.php --fresh
cd ../tests && node demo.mjs
```

Tip: spreek er een eigen uitleg overheen (bijv. met Clipchamp/iMovie) of neem een eigen schermopname op het digibord op, volgens het draaiboek hieronder.

### Draaiboek (± 3 minuten)
| Tijd | Beeld | Wat vertellen we? |
|---|---|---|
| 0:00 | Wachtscherm | Film en kaart bewegen ook zonder bediening: aantrekkelijk op afstand |
| 0:15 | Intro, ‘Start de vaartocht’ | Korte uitleg in drie stappen; ook in het Engels |
| 0:25 | Film + kaart | De boot vaart live mee; de bruggen zijn de ijkpunten |
| 0:40 | Tik op nummer 2 | Varen naar een punt: versneld vooruit |
| 0:50 | Hoofdstuk Gaardbrug | Achteruit varen; slepen over de film |
| 1:05 | Kalisbrug, foto groot | Info uit het bronmateriaal, beelden met zoom en QR-code |
| 1:20 | English, quiz, colofon | Wensen: taal, quiz, geluid; colofon met logo en makers |
| 1:40 | CMS inloggen | Eigen wachtwoord verplicht, rollen, beveiliging |
| 1:55 | Punt bewerken | Tijd uit de video overnemen, plek op de kaart klikken |
| 2:10 | Afbeelding uploaden | Alt-tekst verplicht, automatisch verkleind |
| 2:20 | Vaarroute, quiz, instellingen | Alles zelf te beheren, zonder technische kennis |

## Opbouw presentatie (± 10 minuten + vragen)
1. **Wie zijn wij** – team Grachtgenoten, Tobias en Valerio (30 s)
2. **De vraag van Het Utrechts Archief** – 900 jaar Oudegracht, film uit 1929, families (1 min)
3. **Ons idee** – ‘Vaar mee door 1929’: film + meevarende kaart + verhalen per brug (1 min)
4. **Live demo op het digibord** – volg het draaiboek hierboven, laat een jurylid zelf een punt aantikken (4 min)
5. **Het CMS** – één wijziging live doen (Engelse tekst of een foto) en laten zien dat het scherm hem ophaalt (2 min)
6. **Toegankelijk en veilig** – WCAG 2.1 AA (axe 0 overtredingen, toetsenbord, 400% zoom, reduced motion), beveiliging CMS (1 min)
7. **Keuzes en proces** – waarom OpenStreetMap i.p.v. Google 3D, waarom een eigen CMS, Scrum, tests, AI-gebruik (1 min)
8. **Afsluiting** – wat kan HUA er morgen mee? Archiefbeelden uploaden en klaar voor maart 2027 (30 s)

### Checklist voor 7 december
- [ ] Online versie werkt (HTTPS) en de archiefbeelden staan erin
- [ ] Laptop + HDMI/USB-C-adapter, oplader; app ook lokaal klaar als back-up (zonder internet blijven film, route en punten werken)
- [ ] Browser in kiosk-/volledig-schermmodus, zoom op 100%
- [ ] Inloggegevens CMS bij de hand (geen wachtwoorden op de slides)
- [ ] Demonstratievideo als back-up op een USB-stick
- [ ] Antwoorden voorbereid op: ‘Hoe passen jullie de route aan?’, ‘Wat als de film wordt vervangen?’, ‘Hoe veilig is het CMS?’, ‘Werkt het zonder internet?’
