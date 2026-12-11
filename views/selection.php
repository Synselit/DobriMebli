<section class="section selection-section" id="selection" aria-labelledby="selection-title">
    <div class="shell selection-layout">
        <div class="selection-intro">
            <p class="eyebrow"><?= e($site['sections']['selection']['label']) ?></p>
            <h2 id="selection-title"><?= e($site['sections']['selection']['title']) ?><br><em><?= e($site['sections']['selection']['accent']) ?></em></h2>
            <p><?= e($site['sections']['selection']['description']) ?></p>
            <p class="selection-note"><?= e($site['sections']['selection']['privacy']) ?></p>
        </div>
        <noscript><p class="selection-card">Для підбору потрібен JavaScript. Запит також можна написати в <a href="<?= e($site['instagram']) ?>">Instagram</a>.</p></noscript>
        <div class="selection-card" data-wizard hidden>
            <div class="wizard-progress">
                <span class="eyebrow" data-step-count aria-live="polite"></span>
                <progress value="1" max="<?= count($site['wizard']['steps']) ?>" aria-label="Прогрес підбору"></progress>
            </div>
            <form id="selection-fields" autocomplete="off">
                <fieldset data-step="0" data-step-name="<?= e($site['wizard']['steps'][0]) ?>">
                    <legend tabindex="-1"><?= e($site['wizard']['prompts'][0]) ?></legend>
                    <div class="choices">
                        <?php foreach ($site['categories'] as $key => $category): ?>
                            <label class="choice"><input type="radio" name="category" value="<?= e($category['name']) ?>" required><span><?= e($category['name']) ?></span></label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <fieldset data-step="1" data-step-name="<?= e($site['wizard']['steps'][1]) ?>" data-optional hidden disabled>
                    <legend tabindex="-1"><?= e($site['wizard']['prompts'][1]) ?></legend>
                    <p class="field-help">Заповніть відомі розміри у сантиметрах.</p>
                    <div class="dimension-inputs">
                        <label>Ширина <input type="number" name="width" min="1" max="99999" step="any" inputmode="decimal" placeholder="320"></label>
                        <label>Висота <input type="number" name="height" min="1" max="99999" step="any" inputmode="decimal" placeholder="260"></label>
                        <label>Глибина <input type="number" name="depth" min="1" max="99999" step="any" inputmode="decimal" placeholder="60"></label>
                    </div>
                </fieldset>
                <fieldset data-step="2" data-step-name="<?= e($site['wizard']['steps'][2]) ?>" data-optional hidden disabled>
                    <legend tabindex="-1"><?= e($site['wizard']['prompts'][2]) ?></legend>
                    <div class="choices">
                        <?php foreach ($site['wizard']['styles'] as $style): ?>
                            <label class="choice"><input type="radio" name="style" value="<?= e($style) ?>"><span><?= e($style) ?></span></label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <fieldset data-step="3" data-step-name="<?= e($site['wizard']['steps'][3]) ?>" data-optional hidden disabled>
                    <legend tabindex="-1"><?= e($site['wizard']['prompts'][3]) ?></legend>
                    <p class="field-help">Можна обрати кілька варіантів.</p>
                    <div class="choices">
                        <?php foreach ($site['wizard']['materials'] as $key => $material): ?>
                            <label class="choice"><input type="checkbox" name="material" value="<?= e($material) ?>" data-material="<?= e($key) ?>"><span><?= e($material) ?></span></label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <fieldset data-step="4" data-step-name="<?= e($site['wizard']['steps'][4]) ?>" data-optional hidden disabled>
                    <legend tabindex="-1"><?= e($site['wizard']['prompts'][4]) ?></legend>
                    <label class="stacked-label">Ваш орієнтир у гривнях <input type="number" name="budget" min="1" max="999999999" step="1" inputmode="numeric"></label>
                    <p class="field-help">Залиште поле порожнім, якщо бюджет ще обговорюється.</p>
                </fieldset>
                <fieldset data-step="5" data-step-name="<?= e($site['wizard']['steps'][5]) ?>" data-optional hidden disabled>
                    <legend tabindex="-1"><?= e($site['wizard']['prompts'][5]) ?></legend>
                    <label class="stacked-label">Додаткові побажання <textarea name="notes" maxlength="1200" rows="4" placeholder="Наприклад, місце для вбудованої техніки"></textarea></label>
                    <p class="field-help">Достатньо опису меблів і приміщення.</p>
                </fieldset>
                <fieldset data-step="6" data-step-name="<?= e($site['wizard']['steps'][6]) ?>" hidden disabled>
                    <legend tabindex="-1"><?= e($site['wizard']['prompts'][6]) ?></legend>
                    <label class="sr-only" for="request-text">Готовий текст для копіювання</label>
                    <textarea id="request-text" rows="8" readonly></textarea>
                    <p class="field-help">Відкрийте профіль, натисніть «Повідомлення» і вставте текст.</p>
                    <div class="wizard-result-actions">
                        <button class="button button-primary" data-copy type="button">Скопіювати текст</button>
                        <a class="button button-outline" href="<?= e($site['instagram']) ?>" rel="noopener noreferrer" target="_blank">Відкрити Instagram <?= arrow('diagonal') ?></a>
                    </div>
                    <p class="copy-status" role="status"></p>
                </fieldset>
                <div class="wizard-actions">
                    <button class="button-back" type="button" data-back disabled><span aria-hidden="true">←</span> Назад</button>
                    <button class="button-back" type="button" data-skip hidden>Пропустити</button>
                    <button class="button button-primary" type="submit" data-next>Далі <?= arrow() ?></button>
                    <button class="button-back" type="button" data-restart hidden>Почати заново</button>
                </div>
            </form>
        </div>
    </div>
</section>
