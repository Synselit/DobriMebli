<section class="section gallery" id="gallery" aria-labelledby="gallery-title">
    <div class="shell">
        <header class="section-header">
            <div><p class="eyebrow"><?= e($site['sections']['gallery']['label']) ?></p><h2 id="gallery-title"><?= e($site['sections']['gallery']['title']) ?></h2></div>
            <p><?= e($site['imageNote']) ?></p>
        </header>
        <div class="filters" role="group" aria-label="Фільтрувати концепти" hidden>
            <button type="button" data-filter="all" aria-pressed="true">Усі концепти</button>
            <?php foreach ($site['categories'] as $key => $category): ?>
                <button type="button" data-filter="<?= e($key) ?>" aria-pressed="false"><?= e($category['name']) ?></button>
            <?php endforeach; ?>
        </div>
        <p class="sr-only" id="gallery-status" role="status"></p>
        <div class="gallery-grid">
            <?php foreach ($site['concepts'] as $concept): ?>
                <figure class="concept" data-category="<?= e($concept['category']) ?>">
                    <div class="concept-image">
                        <?= photo($concept['image'], $site['images'], '(max-width: 540px) 92vw, (max-width: 980px) 46vw, 37vw') ?>
                        <button class="concept-open" type="button" aria-label="Розгорнути концепт «<?= e($concept['name']) ?>»" hidden><?= arrow('diagonal') ?></button>
                    </div>
                    <figcaption>
                        <p class="eyebrow"><?= e($site['categories'][$concept['category']]['name']) ?> · <?= e($site['imageLabel']) ?></p>
                        <h3><?= e($concept['name']) ?></h3>
                        <p class="concept-description"><?= e($concept['description']) ?></p>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
        <dialog class="concept-dialog" aria-labelledby="concept-dialog-title">
            <div class="dialog-content">
                <button type="button" class="dialog-close" aria-label="Закрити концепт">×</button>
                <div class="dialog-image"></div>
                <div class="dialog-caption"><p class="eyebrow"><?= e($site['imageLabel']) ?></p><h3 id="concept-dialog-title"></h3><p class="dialog-description"></p></div>
            </div>
        </dialog>
    </div>
</section>
<section class="shell section material-section" id="materials" aria-labelledby="materials-title">
    <figure class="materials-figure">
        <div><?= photo('materials', $site['images'], '(max-width: 760px) 94vw, 48vw') ?></div>
        <figcaption class="image-note"><?= e($site['sections']['materials']['imageNote']) ?></figcaption>
    </figure>
    <div class="materials-copy">
        <p class="eyebrow"><?= e($site['sections']['materials']['label']) ?></p>
        <h2 id="materials-title"><?= e($site['sections']['materials']['title']) ?></h2>
        <p><?= e($site['sections']['materials']['description']) ?></p>
        <ul class="material-list">
            <?php foreach ($site['materials'] as $material): ?>
                <li><span class="swatch <?= e($material['swatch']) ?>" aria-hidden="true"></span><div><h3><?= e($material['name']) ?></h3><p><?= e($material['description']) ?></p></div></li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
<section class="shell section process" id="process" aria-labelledby="process-title">
    <header class="section-header">
        <div><p class="eyebrow"><?= e($site['sections']['process']['label']) ?></p><h2 id="process-title"><?= e($site['sections']['process']['title']) ?></h2></div>
        <p><?= e($site['sections']['process']['description']) ?></p>
    </header>
    <ol class="process-list">
        <?php foreach ($site['process'] as $index => $phase): ?>
            <li><span class="process-number" aria-hidden="true"><?= sprintf('%02d', $index + 1) ?></span><h3><?= e($phase['name']) ?></h3><p><?= e($phase['description']) ?></p></li>
        <?php endforeach; ?>
    </ol>
</section>
