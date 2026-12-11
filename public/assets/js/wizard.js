const formatNumber = new Intl.NumberFormat('uk-UA', { maximumFractionDigits: 3 });

function buildRequest(form) {
    const checked = (name) => form.querySelector(`[name="${name}"]:checked`)?.value;
    const number = (name) => form.elements.namedItem(name).valueAsNumber;
    const dimensions = [['width', 'ширина'], ['height', 'висота'], ['depth', 'глибина']];
    const measures = dimensions.flatMap(([name, label]) => {
        const value = number(name);
        return Number.isFinite(value) ? [`${label} ${formatNumber.format(value)} см`] : [];
    });
    const materials = [...form.querySelectorAll('[name="material"]:checked')].map((input) => input.value);
    const budget = number('budget');
    const notes = form.elements.namedItem('notes').value.trim();
    const style = checked('style');

    return [
        'Вітаю! Хочу обговорити меблі на замовлення.',
        '',
        `Категорія: ${checked('category')}.`,
        ...(measures.length ? [`Приблизні розміри: ${measures.join(', ')}.`] : []),
        ...(style ? [`Стиль: ${style}.`] : []),
        ...(materials.length ? [`Матеріали: ${materials.join(', ')}.`] : []),
        ...(Number.isFinite(budget) ? [`Орієнтовний бюджет: ${formatNumber.format(budget)} грн.`] : []),
        ...(notes ? [`Побажання: ${notes}`] : []),
        '',
        'Підкажіть, будь ласка, що потрібно для подальшого обговорення?',
    ].join('\n');
}

export function initWizard(wizard) {
    const form = wizard.querySelector('form');
    const steps = [...form.querySelectorAll('[data-step]')];
    const progress = wizard.querySelector('progress');
    const count = wizard.querySelector('[data-step-count]');
    const back = wizard.querySelector('[data-back]');
    const next = wizard.querySelector('[data-next]');
    const skip = wizard.querySelector('[data-skip]');
    const restart = wizard.querySelector('[data-restart]');
    const output = wizard.querySelector('#request-text');
    const copy = wizard.querySelector('[data-copy]');
    const status = wizard.querySelector('.copy-status');
    const finalStep = steps.length - 1;
    let current = 0;

    function show(index, moveFocus = true) {
        current = index;
        const isFinal = index === finalStep;
        steps.forEach((step, stepIndex) => {
            step.hidden = stepIndex !== index;
            step.disabled = stepIndex !== index;
        });
        progress.value = index + 1;
        count.textContent = `Крок ${index + 1} з ${steps.length} · ${steps[index].dataset.stepName}`;
        back.disabled = index === 0;
        next.hidden = isFinal;
        skip.hidden = !steps[index].hasAttribute('data-optional');
        next.firstChild.textContent = index === finalStep - 1 ? 'Сформувати запит ' : 'Далі ';
        restart.hidden = !isFinal;
        status.textContent = '';
        if (isFinal) output.value = buildRequest(form);
        if (moveFocus) steps[index].querySelector('legend').focus();
    }

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        if (current < finalStep) show(current + 1);
    });
    form.addEventListener('change', ({ target }) => {
        if (target.name !== 'material' || !target.checked) return;
        const otherOptions = target.dataset.material === 'undecided'
            ? '[data-material]:not([data-material="undecided"])'
            : '[data-material="undecided"]';
        form.querySelectorAll(otherOptions).forEach((option) => { option.checked = false; });
    });
    back.addEventListener('click', () => show(current - 1));
    skip.addEventListener('click', () => {
        for (const field of steps[current].querySelectorAll('input, textarea')) {
            if (field.type === 'radio' || field.type === 'checkbox') field.checked = false;
            else field.value = '';
        }
        show(current + 1);
    });
    restart.addEventListener('click', () => {
        form.reset();
        output.value = '';
        show(0);
    });

    copy.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(output.value);
            status.textContent = 'Текст скопійовано.';
        } catch {
            output.focus();
            output.select();
            status.textContent = document.execCommand('copy')
                ? 'Текст скопійовано.'
                : 'Текст виділено. Скопіюйте його через меню пристрою або клавіатуру.';
        }
    });

    show(0, false);
    wizard.hidden = false;
}
