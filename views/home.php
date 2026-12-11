<section class="hero shell" aria-labelledby="hero-title">
    <div class="hero-copy">
        <p class="eyebrow hero-eyebrow"><span></span><?= e($site['hero']['eyebrow']) ?></p>
        <h1 id="hero-title"><?= e($site['hero']['title']) ?><br><em><?= e($site['hero']['accent']) ?></em></h1>
        <p class="hero-description"><?= e($site['hero']['description']) ?></p>
        <div class="hero-actions">
            <a class="button button-primary" href="#selection">Підібрати меблі <?= arrow('diagonal') ?></a>
            <a class="text-link" href="#catalog">Дивитися каталог <span aria-hidden="true">↓</span></a>
        </div>
        <p class="hero-demo"><?= e($site['demo']) ?></p>
    </div>
    <figure class="hero-figure">
        <div class="hero-image"><?= photo('hero', $site['images'], '(max-width: 760px) 94vw, (max-width: 1500px) 57vw, 840px', true) ?></div>
        <figcaption><span><?= e($site['hero']['caption']) ?></span><span><?= e($site['imageLabel']) ?></span></figcaption>
    </figure>
</section>
<section class="shell about" aria-labelledby="about-title">
    <h2 class="eyebrow" id="about-title"><?= e($site['about']['label']) ?></h2>
    <p><?= e($site['about']['text']) ?></p>
    <a class="text-link" href="<?= e($site['instagram']) ?>" target="_blank" rel="noopener noreferrer">Instagram <?= arrow('diagonal') ?></a>
</section>
<section class="shell section catalog" id="catalog" aria-labelledby="catalog-title">
    <header class="section-header">
        <div><p class="eyebrow"><?= e($site['sections']['catalog']['label']) ?></p><h2 id="catalog-title"><?= e($site['sections']['catalog']['title']) ?></h2></div>
        <p><?= e($site['sections']['catalog']['description']) ?></p>
    </header>
    <div class="catalog-grid">
        <?php foreach ($site['categories'] as $key => $category): ?>
            <article class="catalog-item">
                <a class="catalog-link" href="#gallery" data-category-link="<?= e($key) ?>">
                    <div class="catalog-image"><?= photo($category['image'], $site['images'], '(max-width: 760px) 46vw, (max-width: 1500px) 23vw, 350px') ?></div>
                    <div class="catalog-title"><h3><?= e($category['name']) ?></h3><?= arrow('diagonal') ?></div>
                </a>
                <p><?= e($category['description']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
    <p class="image-note"><?= e($site['sections']['catalog']['imageNote']) ?></p>
</section>
