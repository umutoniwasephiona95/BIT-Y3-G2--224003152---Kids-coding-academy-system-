<?php
namespace App\Support;

/** Private error log: details go to storage/logs, never to the browser. */
final class Logger
{
    public static function error(\Throwable $e, string $route = ''): string
    {
        $id = bin2hex(random_bytes(4));
        $dir = Config::get('log_dir');
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }
        $line = sprintf("[%s] #%s route=%s %s: %s in %s:%d\n%s\n", date('c'), $id, $route,
            get_class($e), $e->getMessage(), $e->getFile(), $e->getLine(), $e->getTraceAsString());
        @file_put_contents($dir . '/app.log', $line, FILE_APPEND | LOCK_EX);
        return $id;
    }
}