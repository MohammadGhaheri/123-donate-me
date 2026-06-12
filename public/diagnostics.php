<?php
declare(strict_types=1);
header('Content-Type: text/html; charset=utf-8');

function h($text) { return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8'); }
function ok($text) { echo '<li class="ok">✅ ' . h($text) . '</li>'; }
function bad($text) { echo '<li class="bad">❌ ' . h($text) . '</li>'; }
function warnx($text) { echo '<li class="warn">⚠️ ' . h($text) . '</li>'; }

echo '<!doctype html><html lang="fa" dir="rtl"><meta charset="utf-8"><title>Donate Diagnostics</title>';
echo '<style>body{font-family:Calibri,Tahoma,Arial,sans-serif;line-height:2;max-width:900px;margin:40px auto;background:#f8fafc;color:#111827}.box{background:#fff;border:1px solid #e5e7eb;border-radius:18px;padding:24px}.ok{color:#166534}.bad{color:#991b1b}.warn{color:#92400e}code{direction:ltr;display:inline-block;background:#f3f4f6;padding:2px 6px;border-radius:6px}</style>';
echo '<body><div class="box"><h1>عیب‌یابی ماژول Donate</h1><ul>';

$root = dirname(__DIR__);
$configFile = $root . '/config/config.php';

if (is_file($configFile)) {
    ok('config/config.php پیدا شد');
    $config = require $configFile;
} else {
    bad('config/config.php پیدا نشد');
    $config = [];
}

if (extension_loaded('pdo')) ok('PDO فعال است'); else bad('PDO فعال نیست');
if (extension_loaded('pdo_mysql')) ok('pdo_mysql فعال است'); else bad('pdo_mysql فعال نیست');
if (extension_loaded('curl')) ok('cURL فعال است'); else bad('cURL فعال نیست');

if (!empty($config['database'])) {
    $db = $config['database'];
    try {
        $dsn = 'mysql:host=' . ($db['host'] ?? 'localhost') . ';port=' . ($db['port'] ?? 3306) . ';dbname=' . ($db['name'] ?? '') . ';charset=' . ($db['charset'] ?? 'utf8mb4');
        $pdo = new PDO($dsn, $db['user'] ?? '', $db['pass'] ?? '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        ok('اتصال دیتابیس موفق بود');
        $prefix = $db['prefix'] ?? 'donate_';
        $table = $prefix . 'donations';
        $stmt = $pdo->query("SHOW TABLES LIKE " . $pdo->quote($table));
        if ($stmt->fetchColumn()) ok("جدول {$table} وجود دارد"); else warnx("جدول {$table} هنوز ساخته نشده؛ install/install.php را اجرا کنید");
    } catch (Throwable $e) {
        bad('اتصال دیتابیس ناموفق: ' . $e->getMessage());
    }
} else {
    bad('تنظیمات database در config.php کامل نیست');
}

if (!empty($config['zarinpal']['merchant_id']) && $config['zarinpal']['merchant_id'] !== 'BIJACK_ZARINPAL_MERCHANT_ID') {
    ok('merchant_id ظاهراً تنظیم شده است');
} else {
    bad('merchant_id هنوز مقدار نمونه است');
}

echo '</ul>';
echo '<p>IP خروجی PHP برای ثبت در زرین‌پال: <code>' . h(@file_get_contents('https://api.ipify.org') ?: 'نامشخص') . '</code></p>';
echo '<p><a href="../">بازگشت به صفحه Donate</a></p>';
echo '<p style="color:#991b1b">بعد از پایان نصب، diagnostics.php و check-ip.php را حذف کنید.</p>';
echo '</div></body></html>';
