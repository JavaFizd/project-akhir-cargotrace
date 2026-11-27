<?php

/**
 * CargoTrace - Built-in Server Router
 * Emulates Apache mod_rewrite when serving via PHP CLI built-in web server.
 */

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''
);

// Serve existing static files in /public directly with correct MIME type
$publicFile = __DIR__.'/public'.$uri;
if ($uri !== '/' && file_exists($publicFile) && !is_dir($publicFile)) {
    $ext = strtolower(pathinfo($publicFile, PATHINFO_EXTENSION));
    $mimes = [
        'css'   => 'text/css',
        'js'    => 'application/javascript',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'png'   => 'image/png',
        'gif'   => 'image/gif',
        'svg'   => 'image/svg+xml',
        'ico'   => 'image/x-icon',
        'webp'  => 'image/webp',
        'woff'  => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf'   => 'font/ttf',
        'json'  => 'application/json',
    ];
    if (isset($mimes[$ext])) {
        header('Content-Type: '.$mimes[$ext]);
    }
    header('Content-Length: '.filesize($publicFile));
    header('Cache-Control: public, max-age=31536000');
    readfile($publicFile);
    exit;
}

require_once __DIR__.'/public/index.php';
