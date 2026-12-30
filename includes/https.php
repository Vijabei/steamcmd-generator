<?php
/**
 * Sends visitors who arrive over plain HTTP to the HTTPS address.
 *
 * Done here rather than in a root .htaccess, because the deployment would
 * replace one that already lives on the server. The browser script is a static
 * file and gets the same redirect from downloads/.htaccess.
 */

/**
 * Returns the HTTPS address to redirect to, or null to serve the page as is.
 *
 * Only the site's own host (with or without "www.") is redirected, and always
 * to BASE_URL: a local installation keeps working without a certificate, and a
 * forged Host header cannot choose the target.
 */
function https_redirect_target(array $server, $baseUrl) {
    $https = strtolower((string)($server['HTTPS'] ?? ''));
    if ($https !== '' && $https !== 'off') {
        return null;
    }
    if (!in_array($server['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
        return null;
    }
    if (parse_url($baseUrl, PHP_URL_SCHEME) !== 'https') {
        return null;
    }

    $withoutWww = function ($host) {
        return preg_replace('/^www\./', '', strtolower($host));
    };
    $host = preg_replace('/:\d+$/', '', (string)($server['HTTP_HOST'] ?? ''));
    if ($withoutWww($host) !== $withoutWww((string)parse_url($baseUrl, PHP_URL_HOST))) {
        return null;
    }

    // An absolute request line ("GET http://host/path") puts the host in here
    $path = preg_replace('~^https?://[^/?]*~i', '', (string)($server['REQUEST_URI'] ?? '/'));
    return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
}

function redirect_to_https() {
    $target = https_redirect_target($_SERVER, BASE_URL);
    if ($target !== null) {
        header('Location: ' . $target, true, 301);
        exit;
    }
}
