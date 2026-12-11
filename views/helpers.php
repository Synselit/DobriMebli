<?php

declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function photo(string $key, array $images, string $sizes, bool $priority = false): string
{
    $image = $images[$key];
    $widths = $image['widths'];
    $largest = $widths[array_key_last($widths)];
    $variants = array_map(static fn (int $width): string => "assets/images/$key-$width.webp {$width}w", $widths);
    $loading = $priority ? 'fetchpriority="high"' : 'loading="lazy" decoding="async"';

    return '<img src="assets/images/' . e("$key-$largest.webp") . '" srcset="' . e(implode(', ', $variants))
        . '" sizes="' . e($sizes) . '" alt="' . e($image['alt']) . '" width="' . $largest
        . '" height="' . $image['height'] . '" ' . $loading . '>';
}

function arrow(string $direction = 'right'): string
{
    $class = $direction === 'diagonal' ? 'arrow icon-diagonal' : 'arrow';
    return '<span class="' . $class . '" aria-hidden="true"></span>';
}
