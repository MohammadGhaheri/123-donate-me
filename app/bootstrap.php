<?php
declare(strict_types=1);

$config = require __DIR__ . '/../config/config.php';
date_default_timezone_set($config['app']['timezone'] ?? 'Asia/Tehran');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function config_value(string $path, mixed $default = null): mixed
{
    global $config;
    $value = $config;
    foreach (explode('.', $path) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function base_url(string $path = ''): string
{
    $base = rtrim((string)config_value('app.base_url'), '/');
    return $base . ($path ? '/' . ltrim($path, '/') : '');
}

function table_name(string $name): string
{
    return (string)config_value('database.prefix', 'donate_') . $name;
}

function pdo(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $db = config_value('database');
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $db['host'] ?? 'localhost',
        (int)($db['port'] ?? 3306),
        $db['name'] ?? '',
        $db['charset'] ?? 'utf8mb4'
    );

    $pdo = new PDO($dsn, $db['user'] ?? '', $db['pass'] ?? '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
    ]);

    return $pdo;
}

function ensure_schema(): void
{
    $table = table_name('donations');
    $sql = "CREATE TABLE IF NOT EXISTS `$table` (
        `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        `order_id` VARCHAR(64) NOT NULL,
        `donor_name` VARCHAR(190) NULL,
        `email` VARCHAR(190) NULL,
        `mobile` VARCHAR(32) NULL,
        `project` VARCHAR(190) NULL,
        `message` TEXT NULL,
        `amount` BIGINT UNSIGNED NOT NULL,
        `currency` VARCHAR(8) NOT NULL DEFAULT 'IRT',
        `status` VARCHAR(32) NOT NULL DEFAULT 'created',
        `authority` VARCHAR(255) NULL,
        `ref_id` VARCHAR(64) NULL,
        `card_hash` VARCHAR(128) NULL,
        `card_pan` VARCHAR(32) NULL,
        `zarinpal_code` INT NULL,
        `zarinpal_message` VARCHAR(255) NULL,
        `show_name` TINYINT(1) NOT NULL DEFAULT 1,
        `show_message` TINYINT(1) NOT NULL DEFAULT 1,
        `show_amount` TINYINT(1) NOT NULL DEFAULT 1,
        `accept_terms` TINYINT(1) NOT NULL DEFAULT 0,
        `ip_address` VARCHAR(64) NULL,
        `user_agent` VARCHAR(255) NULL,
        `request_payload` JSON NULL,
        `verify_payload` JSON NULL,
        `created_at` DATETIME NOT NULL,
        `updated_at` DATETIME NOT NULL,
        `paid_at` DATETIME NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `uq_order_id` (`order_id`),
        KEY `idx_status` (`status`),
        KEY `idx_authority` (`authority`),
        KEY `idx_paid_at` (`paid_at`),
        KEY `idx_amount` (`amount`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    pdo()->exec($sql);
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        throw new RuntimeException('درخواست نامعتبر است. صفحه را رفرش کنید و دوباره تلاش کنید.');
    }
}

function amount_to_int(mixed $value): int
{
    $value = preg_replace('/[^\d]/', '', (string)$value);
    return $value === '' ? 0 : (int)$value;
}

function format_money(int $amount): string
{
    $currency = config_value('zarinpal.currency', 'IRT');
    $unit = $currency === 'IRR' ? 'ریال' : 'تومان';
    return number_format($amount) . ' ' . $unit;
}

function safe_public_name(?string $name, bool $showName): string
{
    $name = trim((string)$name);
    if (!$showName || $name === '') {
        return 'حامی ناشناس';
    }
    return mb_substr($name, 0, 60, 'UTF-8');
}

function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require __DIR__ . '/../public/views/' . $view . '.php';
}

function generate_order_id(): string
{
    return 'DON-' . date('Ymd-His') . '-' . strtoupper(bin2hex(random_bytes(3)));
}

function zarinpal_endpoint(string $type): string
{
    $sandbox = (bool)config_value('zarinpal.sandbox', false);
    if ($sandbox) {
        return match ($type) {
            'request' => 'https://sandbox.zarinpal.com/pg/v4/payment/request.json',
            'verify' => 'https://sandbox.zarinpal.com/pg/v4/payment/verify.json',
            'startpay' => 'https://sandbox.zarinpal.com/pg/StartPay/',
            default => throw new InvalidArgumentException('Invalid endpoint type'),
        };
    }

    return match ($type) {
        'request' => 'https://payment.zarinpal.com/pg/v4/payment/request.json',
        'verify' => 'https://payment.zarinpal.com/pg/v4/payment/verify.json',
        'startpay' => 'https://payment.zarinpal.com/pg/StartPay/',
        default => throw new InvalidArgumentException('Invalid endpoint type'),
    };
}

function http_json_post(string $url, array $payload): array
{
    if (!function_exists('curl_init')) {
        throw new RuntimeException('cURL روی هاست فعال نیست.');
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json'],
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 30,
    ]);

    $body = curl_exec($ch);
    $error = curl_error($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($body === false) {
        throw new RuntimeException('خطای اتصال به زرین‌پال: ' . $error);
    }

    $json = json_decode($body, true);
    if (!is_array($json)) {
        throw new RuntimeException('پاسخ نامعتبر از زرین‌پال. HTTP ' . $httpCode . ' Body: ' . mb_substr($body, 0, 300, 'UTF-8'));
    }

    return $json + ['_http_code' => $httpCode];
}

function get_recent_donations(int $limit = 5): array
{
    try {
        ensure_schema();
        $table = table_name('donations');
        $limit = max(1, min(20, $limit));
        $stmt = pdo()->query("SELECT donor_name, amount, currency, project, message, show_name, show_message, show_amount, paid_at FROM `$table` WHERE status IN ('paid','verified_before') ORDER BY paid_at DESC, id DESC LIMIT $limit");
        return $stmt->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

function get_top_donations(int $limit = 5): array
{
    try {
        ensure_schema();
        $table = table_name('donations');
        $limit = max(1, min(20, $limit));
        $stmt = pdo()->query("SELECT donor_name, amount, currency, project, message, show_name, show_message, show_amount, paid_at FROM `$table` WHERE status IN ('paid','verified_before') ORDER BY amount DESC, paid_at DESC LIMIT $limit");
        return $stmt->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

function log_error(Throwable $e): void
{
    $line = '[' . date('Y-m-d H:i:s') . '] ' . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n\n";
    @file_put_contents(__DIR__ . '/../storage/logs/error.log', $line, FILE_APPEND);
}
