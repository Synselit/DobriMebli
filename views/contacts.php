<section class="shell section faq-section" aria-labelledby="faq-title">
    <div><p class="eyebrow"><?= e($site['sections']['faq']['label']) ?></p><h2 id="faq-title"><?= e($site['sections']['faq']['title']) ?></h2></div>
    <div class="faq-list">
        <?php foreach ($site['faq'] as $item): ?>
            <details><summary><?= e($item['question']) ?></summary><p><?= e($item['answer']) ?></p></details>
        <?php endforeach; ?>
    </div>
</section>
<section class="section contact-section" id="contacts" aria-labelledby="contacts-title">
    <div class="shell contact-layout">
        <div><p class="eyebrow"><?= e($site['sections']['contacts']['label']) ?> · <?= e($site['city']) ?></p><h2 id="contacts-title"><?= e($site['sections']['contacts']['title']) ?></h2></div>
        <address>
            <a class="contact-phone" href="<?= e($site['phoneLink']) ?>"><?= e($site['phone']) ?> <?= arrow('diagonal') ?></a>
            <a class="text-link" href="<?= e($site['instagram']) ?>" rel="noopener noreferrer" target="_blank">Instagram <?= e($site['handle']) ?> <?= arrow('diagonal') ?></a>
        </address>
    </div>
</section>
