<?php
// Small view/helper functions used by controllers and templates.

/** Escape output (prevents XSS). Use for EVERY value printed into HTML. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function base_path(): string
{
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    return rtrim($dir, '/');
}

/** URL of a route of this module, e.g. url('orders/show', ['number' => 'SR-1']). */
function url(string $route, array $params = []): string
{
    $query = ['r' => $route] + $params;
    return base_path() . '/index.php?' . http_build_query($query);
}

function asset(string $path): string
{
    return base_path() . '/public/' . ltrim($path, '/');
}

/** Link to a page owned by another team member (see config/config.php). */
function link_to(string $name): string
{
    return base_path() . '/' . Config::get('links.' . $name, '#');
}

function money($amount): string
{
    return number_format((float) $amount, 0, ',', '.') . ' ₫';
}

/** Logged-in member stored in the session by the login page: ['id' => .., 'name' => .., 'email' => ..]. */
function current_user(): ?array
{
    return (isset($_SESSION['user']['id'])) ? $_SESSION['user'] : null;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

/** Value the user typed before a failed submit (Post/Redirect/Get). */
function old(string $field, $default = '')
{
    return $_SESSION['old'][$field] ?? $default;
}

function field_error(string $field): string
{
    return $_SESSION['errors'][$field] ?? '';
}
