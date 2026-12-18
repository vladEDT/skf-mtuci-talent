<?php

if (in_array(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), ['/mtuci.svg', '/mark.svg', '/monochrome.svg', '/favicon.ico', '/favicon-16x16.png', '/favicon-32x32.png', '/apple-touch-icon.png'], true)) {
    return false;
}

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if (preg_match('~^/vendor/moonshine/[A-Za-z0-9_./-]+\.(css|js|woff2?|ttf|svg|png|ico|webp)$~', $path) && ! str_contains($path, '..') && is_file(__DIR__.'/public'.$path)) {
    return false;
}
require __DIR__.'/public/index.php';
