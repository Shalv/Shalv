<?php
if (!defined('BASE_PATH')) { define('BASE_PATH', dirname(__DIR__)); }
function envv(string $key, ?string $default = null): ?string {
    static $env = null;
    if ($env === null) {
        $env = [];
        $file = BASE_PATH . '/.env';
        if (is_file($file)) {
            foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
                [$k, $v] = explode('=', $line, 2);
                $env[trim($k)] = trim($v, " \t\n\r\0\x0B\"");
            }
        }
    }
    return $_ENV[$key] ?? getenv($key) ?: ($env[$key] ?? $default);
}
return [
    'app_name' => envv('APP_NAME', 'Coreenact Support Portal'),
    'app_url' => envv('APP_URL', 'http://localhost'),
    'session_timeout' => (int) envv('SESSION_TIMEOUT', '1800'),
    'db' => ['host'=>envv('DB_HOST','127.0.0.1'),'name'=>envv('DB_NAME','coreenact_support'),'user'=>envv('DB_USER','root'),'pass'=>envv('DB_PASS','')],
    'mail_from' => envv('MAIL_FROM', 'support@coreenact.com'),
];
