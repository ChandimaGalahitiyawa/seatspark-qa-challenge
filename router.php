<?php
// Router for PHP's built-in server: php -S 127.0.0.1:8000 router.php
// Blocks direct access to internal folders (Apache uses .htaccess instead).
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
if (preg_match('#^/(lib|data|tests|tools|qa|\.instructor|\.git)(/|$)#i', $path)
    || preg_match('#\.(md|json|csv|sh|lock)$#i', $path)) {
    http_response_code(403);
    echo 'Forbidden';
    return true;
}
return false;
