<?php
namespace App\Support;

final class Config
{
    private static ?array $data = null;

    public static function get(string $path, $default = null)
    {
        self::$data ??= require dirname(__DIR__) . '/config/config.php';
        $node = self::$data;
        foreach (explode('.', $path) as $part) {
            if (!is_array($node) || !array_key_exists($part, $node)) {
                return $default;
            }
            $node = $node[$part];
        }
        return $node;
    }
}