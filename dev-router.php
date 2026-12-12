<?php
/**
 * Local dev router for `php -S` (mimics the Apache .htaccess behavior:
 * serve files under public/ directly, deny sensitive paths, route
 * everything else through index.php).
 *
 * Usage: PHP_CLI_SERVER_WORKERS=8 php -S 127.0.0.1:8080 dev-router.php
 * (Not used in production — cPanel/Apache handles this via .htaccess.)
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// SECURITY: never serve sensitive files/folders (.env has DB credentials!).
if (
    preg_match('#^/(\.env|\.git|\.hg|\.svn|\.user\.ini|composer\.(json|lock)|package(-lock)?\.json|phpunit\.)#i', $path)
    || preg_match('#^/(app|writable|vendor|system|tests|bootstrap|storage)(/|$)#i', $path)
    || preg_match('/\.(log|ini|sh|sql|bak|old|yml|yaml|md)$/i', $path)
) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Forbidden';
    exit;
}

// Browser autorequests /favicon.ico — it lives in public/.
if ($path === '/favicon.ico') {
    header('Location: /public/favicon.ico', true, 302);
    exit;
}

// Static assets under public/ are served directly by PHP's built-in server.
if (str_starts_with($path, '/public/') && is_file(__DIR__ . $path)) {
    return false;
}

require __DIR__ . '/index.php';
