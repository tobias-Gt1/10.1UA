/**
 * Vaste teksten van de interface in het Nederlands en Engels.
 * Teksten uit het CMS (titels, uitleg, punten) komen uit de content-JSON.
 */
export const STRINGS = {
    nl: {
        skipToInfo: 'Ga naar de informatie',
        options: 'Opties',
        otherLanguage: 'English',
        otherLanguageLong: 'In English',
        switchLanguage: 'Switch to English',
        sound: 'Geluid',
        soundOn: 'Geluid staat aan',
        soundOff: 'Geluid staat uit',
        quiz: 'Quiz',
        help: 'Uitleg',
        about: 'Colofon',
        aboutTitle: 'Over deze applicatie',
        filmHeading: 'De film uit 1929',
        videoDescription: 'Stomme film uit 1929, opgenomen vanaf een varende boot op de Oudegracht, van de Gaardbrug tot onder het stadhuis. De tekst naast de film vertelt wat je ziet.',
        dragHint: 'Sleep over de film om te varen',
        back10: '10 seconden terug varen',
        forward10: '10 seconden vooruit varen',
        play: 'Film afspelen',
        pause: 'Film pauzeren',
        position: 'Positie in de film',
        chaptersHeading: 'Vaar naar',
        sailTo: 'Vaar naar',
        sailingTo: 'Je vaart naar',
        mapHeading: 'Waar vaar je?',
        mapLabel: 'Kaart van de Oudegracht met de vaarroute',
        mapHelp: 'Tik op een nummer om ernaartoe te varen.',
        followBoat: 'Volg de boot',
        boat: 'De boot',
        nowPassing: 'Je vaart nu langs',
        nowAt: 'Nu bij',
        previousPlace: 'Vorige plek',
        nextPlace: 'Volgende plek',
        enlargeImage: 'Vergroot afbeelding',
        step1: 'Kijk de film van de vaartocht',
        step2: 'Volg de boot op de kaart',
        step3: 'Tik op een nummer en vaar erheen',
        start: 'Start de vaartocht',
        tapToStart: 'Tik om te beginnen',
        close: 'Sluiten',
        zoomStage: 'Afbeelding. Knijp of gebruik de knoppen om in te zoomen, sleep om te verschuiven.',
        zoomIn: 'Inzoomen',
        zoomOut: 'Uitzoomen',
        zoomReset: 'Zoom herstellen',
        previousImage: 'Vorige afbeelding',
        nextImage: 'Volgende afbeelding',
        scanQr: 'Scan en bekijk dit beeld thuis in het archief',
        imageOf: 'van',
        quizTitle: 'Quiz',
        question: 'Vraag',
        of: 'van',
        correct: 'Goed zo!',
        wrong: 'Helaas, dat is niet goed.',
        rightAnswerWas: 'Het goede antwoord is',
        correctMark: 'goed antwoord',
        wrongMark: 'jouw antwoord',
        nextQuestion: 'Volgende vraag',
        showScore: 'Bekijk je score',
        scoreText: (score, total) => `Je had ${score} van de ${total} vragen goed!`,
        scorePraise: (score, total) => score === total ? 'Geweldig, jij bent een echte grachtenkenner!' : score >= total / 2 ? 'Goed gedaan! Kijk de film nog eens voor de rest.' : 'Kijk de film nog eens en probeer het opnieuw!',
        playAgain: 'Nog een keer',
        backToFilm: 'Terug naar de film',
        noQuiz: 'Er zijn nog geen quizvragen.',
        loadError: 'De inhoud kon niet worden geladen.',
        time: (current, total) => `${current} van ${total}`,
    },
    en: {
        skipToInfo: 'Skip to the information',
        options: 'Options',
        otherLanguage: 'Nederlands',
        otherLanguageLong: 'In het Nederlands',
        switchLanguage: 'Schakel naar Nederlands',
        sound: 'Sound',
        soundOn: 'Sound is on',
        soundOff: 'Sound is off',
        quiz: 'Quiz',
        help: 'How it works',
        about: 'Credits',
        aboutTitle: 'About this application',
        filmHeading: 'The film from 1929',
        videoDescription: 'Silent film from 1929, shot from a boat sailing along the Oudegracht, from the Gaardbrug to underneath the city hall. The text next to the film tells you what you see.',
        dragHint: 'Drag across the film to sail',
        back10: 'Sail back 10 seconds',
        forward10: 'Sail forward 10 seconds',
        play: 'Play film',
        pause: 'Pause film',
        position: 'Position in the film',
        chaptersHeading: 'Sail to',
        sailTo: 'Sail to',
        sailingTo: 'Sailing to',
        mapHeading: 'Where are you sailing?',
        mapLabel: 'Map of the Oudegracht with the boat route',
        mapHelp: 'Tap a number to sail there.',
        followBoat: 'Follow the boat',
        boat: 'The boat',
        nowPassing: 'You are now passing',
        nowAt: 'Now at',
        previousPlace: 'Previous place',
        nextPlace: 'Next place',
        enlargeImage: 'Enlarge image',
        step1: 'Watch the film of the boat trip',
        step2: 'Follow the boat on the map',
        step3: 'Tap a number and sail there',
        start: 'Start the boat trip',
        tapToStart: 'Tap to start',
        close: 'Close',
        zoomStage: 'Image. Pinch or use the buttons to zoom, drag to move.',
        zoomIn: 'Zoom in',
        zoomOut: 'Zoom out',
        zoomReset: 'Reset zoom',
        previousImage: 'Previous image',
        nextImage: 'Next image',
        scanQr: 'Scan to view this image at home in the archive',
        imageOf: 'of',
        quizTitle: 'Quiz',
        question: 'Question',
        of: 'of',
        correct: 'Well done!',
        wrong: 'Sorry, that is not right.',
        rightAnswerWas: 'The right answer is',
        correctMark: 'right answer',
        wrongMark: 'your answer',
        nextQuestion: 'Next question',
        showScore: 'See your score',
        scoreText: (score, total) => `You got ${score} out of ${total} questions right!`,
        scorePraise: (score, total) => score === total ? 'Brilliant, you are a true canal expert!' : score >= total / 2 ? 'Well done! Watch the film again for the rest.' : 'Watch the film again and give it another try!',
        playAgain: 'Play again',
        backToFilm: 'Back to the film',
        noQuiz: 'There are no quiz questions yet.',
        loadError: 'The content could not be loaded.',
        time: (current, total) => `${current} of ${total}`,
    },
};

let current = 'nl';

export function setLang(lang) {
    current = STRINGS[lang] ? lang : 'nl';
    document.documentElement.lang = current;
    return current;
}

export function getLang() {
    return current;
}

export function t(key, ...args) {
    const value = STRINGS[current][key] ?? STRINGS.nl[key] ?? key;
    return typeof value === 'function' ? value(...args) : value;
}

/** Kiest de tekst in de huidige taal uit een {nl, en}-object uit het CMS. */
export function pick(pair) {
    if (!pair) return '';
    return pair[current] || pair.nl || '';
}

/** Vult alle elementen met data-i18n (tekst) en data-i18n-label (aria-label). */
export function applyStaticTexts(root = document) {
    root.querySelectorAll('[data-i18n]').forEach((el) => { el.textContent = t(el.dataset.i18n); });
    root.querySelectorAll('[data-i18n-label]').forEach((el) => { el.setAttribute('aria-label', t(el.dataset.i18nLabel)); });
}

export function formatTime(seconds) {
    const s = Math.max(0, Math.floor(seconds || 0));
    return `${Math.floor(s / 60)}:${String(s % 60).padStart(2, '0')}`;
}

export function spokenTime(seconds) {
    const s = Math.max(0, Math.floor(seconds || 0));
    const m = Math.floor(s / 60);
    const r = s % 60;
    if (current === 'en') return `${m} minute${m === 1 ? '' : 's'} ${r} second${r === 1 ? '' : 's'}`;
    return `${m} ${m === 1 ? 'minuut' : 'minuten'} ${r} seconden`;
}
