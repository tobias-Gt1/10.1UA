<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/admin.php';

$user = Auth::user();
admin_header('Handleiding', $user, 'help.php');
?>
<h1>Handleiding voor medewerkers</h1>
<p class="lead">Met dit CMS beheer je alle inhoud van ‘Ontmoet de Oudegracht’ zonder technische kennis. Wijzigingen zijn direct opgeslagen. Het scherm in de tentoonstelling haalt de nieuwe inhoud vanzelf op zodra niemand het gebruikt (binnen ongeveer vijf minuten).</p>

<section class="card">
    <h2>Een punt langs de gracht wijzigen</h2>
    <ol>
        <li>Ga naar <strong>Punten &amp; afbeeldingen</strong> en kies <strong>Bewerken</strong> bij het punt.</li>
        <li>Pas de titel en de tekst aan. Schrijf kort en begrijpelijk: de doelgroep is families.</li>
        <li>Vul ook de Engelse tekst in. Laat je die leeg, dan zien Engelstalige bezoekers de Nederlandse tekst.</li>
        <li><strong>Moment in de film</strong>: speel de video af tot het punt in beeld komt en klik op <em>Neem tijd van de video over</em>.</li>
        <li><strong>Plek op de kaart</strong>: klik op de kaart of sleep de speld naar de juiste plek.</li>
        <li>Klik op <strong>Wijzigingen opslaan</strong>.</li>
    </ol>
</section>

<section class="card">
    <h2>Een archiefbeeld toevoegen</h2>
    <ol>
        <li>Open het punt en ga naar <strong>Afbeeldingen</strong>.</li>
        <li>Bij beelden met de melding <em>Nog geen bestand</em>: klik op <strong>Bewerken / uploaden</strong>, open de link naar de collectie, download het beeld en upload het.</li>
        <li>Een nieuw beeld voeg je toe met <strong>+ Afbeelding toevoegen</strong>.</li>
        <li>Schrijf altijd een <strong>alt-tekst</strong>: een korte beschrijving van wat er te zien is. Die wordt voorgelezen aan bezoekers die slecht zien.</li>
        <li>Vul de <strong>link naar de collectie</strong> in. Bezoekers zien dan een QR-code om het beeld thuis te bekijken.</li>
        <li>Met de pijltjes ↑ ↓ bepaal je de volgorde.</li>
    </ol>
</section>

<section class="card">
    <h2>De boot op de kaart klopt niet precies</h2>
    <p>Ga naar <strong>Vaarroute</strong>. Een ijkpunt koppelt een moment in de film aan een plek. Zet de video op het moment dat de boot onder een brug vaart, klik op <em>Neem tijd over</em> en klik op die brug op de kaart. Sla op. Tussen de ijkpunten vaart de boot gelijkmatig.</p>
</section>

<section class="card">
    <h2>Quiz, teksten en instellingen</h2>
    <ul>
        <li><strong>Quiz</strong>: vragen toevoegen, wijzigen of tijdelijk onzichtbaar maken.</li>
        <li><strong>Teksten &amp; instellingen</strong>: de uitleg bij het opstarten, de colofon, de standaardtaal, het geluid en na hoeveel seconden het scherm teruggaat naar het wachtscherm.</li>
        <li><strong>Gebruikers</strong> (alleen beheerders): collega’s toegang geven en wachtwoorden resetten.</li>
    </ul>
</section>

<section class="card">
    <h2>Veiligheid</h2>
    <ul>
        <li>Deel je wachtwoord nooit. Iedere medewerker krijgt een eigen account.</li>
        <li>Na <?= (int) config('session_timeout_minutes', 60) ?> minuten zonder activiteit word je automatisch uitgelogd.</li>
        <li>Na 5 mislukte inlogpogingen moet je 15 minuten wachten.</li>
    </ul>
</section>
<?php
admin_footer();
