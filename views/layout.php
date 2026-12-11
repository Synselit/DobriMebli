<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#f6f3ec">
    <meta name="description" content="<?= e($site['description']) ?>">
    <title><?= e($site['name']) ?> — меблі на замовлення у Рівному</title>
    <link rel="icon" href="assets/favicon.png" type="image/png">
    <link rel="stylesheet" href="assets/css/site.css">
    <script type="module" src="assets/js/site.js"></script>
</head>
<body>
    <a class="skip-link" href="#main">До основного вмісту</a>
    <header class="site-header" id="top">
        <div class="shell header-inner">
            <a class="wordmark" href="#top" aria-label="<?= e($site['name']) ?> — на початок">
                <span class="brand-mark" aria-hidden="true"><i></i><i></i><i></i></span>
                <span><?= e($site['name']) ?></span>
            </a>
            <button class="menu-toggle" type="button" aria-controls="navigation" aria-expanded="false" hidden>
                <span class="menu-lines" aria-hidden="true"></span> Меню
            </button>
            <nav class="header-nav" id="navigation" aria-label="Основна навігація">
                <?php foreach ($site['navigation'] as $anchor => $label): ?>
                    <a href="#<?= e($anchor) ?>"><?= e($label) ?></a>
                <?php endforeach; ?>
            </nav>
            <a class="button button-outline header-cta" href="#selection">Обговорити проєкт <?= arrow('diagonal') ?></a>
        </div>
    </header>
    <main id="main">
        <?php require __DIR__ . '/home.php'; ?>
        <?php require __DIR__ . '/concepts.php'; ?>
        <?php require __DIR__ . '/selection.php'; ?>
        <?php require __DIR__ . '/contacts.php'; ?>
    </main>
    <footer class="site-footer">
        <div class="shell footer-inner">
            <a class="wordmark" href="#top" aria-label="<?= e($site['name']) ?> — на початок"><span class="brand-mark" aria-hidden="true"><i></i><i></i><i></i></span><?= e($site['name']) ?></a>
            <p><?= e($site['demo']) ?></p>
            <a class="text-link" href="#top">На початок <span aria-hidden="true">↑</span></a>
        </div>
    </footer>
    <a class="mobile-contact" href="<?= e($site['phoneLink']) ?>" aria-label="Зателефонувати <?= e($site['phone']) ?>">Зателефонувати <?= arrow('diagonal') ?></a>
</body>
</html>
