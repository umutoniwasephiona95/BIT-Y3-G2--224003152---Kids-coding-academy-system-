<?php
/** Escape for HTML output (XSS defence). */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Build a front-controller URL. */
function url(string $route, array $params = []): string
{
    return 'index.php?' . http_build_query(['route' => $route] + $params);
}

/** Read a previously submitted value for re-populating a form. */
function old(array $input, string $key, $default = ''): string
{
    return e($input[$key] ?? $default);
}