<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
$dist = $root . '/dist';
$public = $root . '/public';

function makeDirectory(string $path): void
{
    if (!is_dir($path) && !mkdir($path, 0755, true) && !is_dir($path)) {
        throw new RuntimeException("Cannot create directory: $path");
    }
}

ob_start();
require $public . '/index.php';
$html = ob_get_clean();
makeDirectory($dist);

if (file_put_contents($dist . '/index.html', $html) === false || !touch($dist . '/.nojekyll')) {
    throw new RuntimeException('Cannot write the static index or .nojekyll file');
}

$assets = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($public . '/assets', FilesystemIterator::SKIP_DOTS));
foreach ($assets as $asset) {
    $path = $asset->getPathname();
    $relative = substr($path, strlen($public) + 1);
    $target = $dist . '/' . $relative;
    makeDirectory(dirname($target));
    if (!copy($path, $target)) {
        throw new RuntimeException("Cannot copy asset: $relative");
    }
}

fwrite(STDOUT, "Static site built in dist/\n");
