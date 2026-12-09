<?php
namespace App\Support;

final class Auth
{
    public static function start(): void
    {
        session_name('KIDSACADEMYSESSID');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => !empty($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();

        $timeout = (int) Config::get('session_timeout', 1800);
        if (isset($_SESSION['user']) && isset($_SESSION['last_seen']) && time() - $_SESSION['last_seen'] > $timeout) {
            self::logout();
            session_start();
            Flash::set('warning', 'Your session expired. Please log in again.');
        }
        $_SESSION['last_seen'] = time();
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);               // prevents session fixation
        $_SESSION['user'] = [
            'id' => (int) $user['user_id'], 'username' => $user['username'], 'role' => $user['role'],
        ];
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public static function check(): bool   { return isset($_SESSION['user']); }
    public static function user(): ?array  { return $_SESSION['user'] ?? null; }
    public static function id(): int       { return (int) ($_SESSION['user']['id'] ?? 0); }
    public static function isAdmin(): bool { return ($_SESSION['user']['role'] ?? '') === 'admin'; }
}