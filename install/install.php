<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

header('Content-Type: text/html; charset=utf-8');

try {
    ensure_schema();
    echo '<!doctype html><html lang="fa" dir="rtl"><meta charset="utf-8"><body style="font-family:Calibri,Tahoma,Arial;line-height:2;max-width:800px;margin:40px auto">';
    echo '<h1>نصب با موفقیت انجام شد</h1>';
    echo '<p>جدول دیتابیس ماژول Donate ساخته یا بررسی شد.</p>';
    echo '<p style="color:#991b1b">اکنون برای امنیت، پوشه install را از هاست حذف کنید.</p>';
    echo '<p><a href="../">بازگشت به صفحه حمایت</a></p>';
    echo '</body></html>';
} catch (Throwable $e) {
    http_response_code(500);
    echo '<pre dir="ltr">' . e($e->getMessage()) . "\n\n" . e($e->getTraceAsString()) . '</pre>';
}
