/**
 * Quiz voor families: één vraag per keer, drie grote antwoordknoppen.
 * Goed/fout wordt met tekst, symbool én kleur getoond (niet alleen kleur).
 */
import { t, pick } from './i18n.js';
import * as sound from './sound.js';

export function createQuiz(dialog, questions, { onOpen, onClose } = {}) {
    const progress = dialog.querySelector('#quiz-progress');
    const title = dialog.querySelector('#quiz-title');
    const answers = dialog.querySelector('#quiz-answers');
    const feedback = dialog.querySelector('#quiz-feedback');
    const actions = dialog.querySelector('#quiz-actions');

    let index = 0;
    let score = 0;
    let answered = null;

    function button(label, className, onClick) {
        const el = document.createElement('button');
        el.type = 'button';
        el.className = className;
        el.textContent = label;
        el.addEventListener('click', onClick);
        return el;
    }

    function renderQuestion() {
        const q = questions[index];
        answered = null;
        progress.textContent = `${t('question')} ${index + 1} ${t('of')} ${questions.length}`;
        title.textContent = pick(q.question);
        feedback.textContent = '';
        actions.replaceChildren();
        answers.replaceChildren(...q.answers.map((answer, i) => {
            const el = document.createElement('button');
            el.type = 'button';
            el.className = 'answer';
            const letter = document.createElement('span');
            letter.className = 'answer__letter';
            letter.setAttribute('aria-hidden', 'true');
            letter.textContent = 'ABC'[i];
            const text = document.createElement('span');
            text.textContent = pick(answer);
            const mark = document.createElement('span');
            mark.className = 'answer__mark';
            el.append(letter, text, mark);
            el.addEventListener('click', () => choose(i));
            return el;
        }));
        answers.querySelector('button')?.focus();
    }

    function choose(choice) {
        if (answered !== null) return;
        answered = choice;
        const q = questions[index];
        const buttons = [...answers.querySelectorAll('.answer')];
        buttons.forEach((el, i) => {
            el.disabled = true;
            const mark = el.querySelector('.answer__mark');
            if (i === q.correct) { el.classList.add('is-correct'); mark.textContent = `✓ ${t('correctMark')}`; }
            else if (i === choice) { el.classList.add('is-wrong'); mark.textContent = `✗ ${t('wrongMark')}`; }
        });
        const good = choice === q.correct;
        if (good) { score += 1; sound.correct(); } else { sound.wrong(); }
        const explanation = pick(q.explanation);
        feedback.textContent = good
            ? `${t('correct')} ${explanation}`
            : `${t('wrong')} ${t('rightAnswerWas')}: ${pick(q.answers[q.correct])}. ${explanation}`;

        const last = index === questions.length - 1;
        const nextButton = button(last ? t('showScore') : t('nextQuestion'), 'button button--primary button--large', () => {
            if (last) renderScore(); else { index += 1; renderQuestion(); }
        });
        actions.replaceChildren(nextButton);
        nextButton.focus();
    }

    function renderScore() {
        progress.textContent = t('quizTitle');
        title.textContent = t('scoreText', score, questions.length);
        const big = document.createElement('p');
        big.className = 'quiz__score';
        big.textContent = `${score} / ${questions.length}`;
        answers.replaceChildren(big);
        feedback.textContent = t('scorePraise', score, questions.length);
        actions.replaceChildren(
            button(t('playAgain'), 'button button--primary button--large', start),
            button(t('backToFilm'), 'button', () => dialog.close()),
        );
        actions.querySelector('button').focus();
    }

    function start() {
        index = 0;
        score = 0;
        if (!questions.length) {
            progress.textContent = t('quizTitle');
            title.textContent = t('noQuiz');
            answers.replaceChildren();
            actions.replaceChildren(button(t('backToFilm'), 'button', () => dialog.close()));
            return;
        }
        renderQuestion();
    }

    dialog.addEventListener('close', () => onClose?.());

    return {
        open() {
            start();
            dialog.showModal();
            (answers.querySelector('button') || actions.querySelector('button'))?.focus();
            onOpen?.();
        },
        /** Na het wisselen van taal de huidige vraag opnieuw tonen. */
        refresh() {
            if (!dialog.open) return;
            if (answered === null && questions[index]) renderQuestion(); else if (!questions.length) start();
        },
    };
}
