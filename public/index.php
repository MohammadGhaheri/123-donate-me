<?php
declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

$action = $_GET['action'] ?? 'home';

try {
    if ($action === 'home') {
        render('home', [
            'recentDonations' => get_recent_donations((int)config_value('donation.show_recent_count', 5)),
            'topDonations' => get_top_donations((int)config_value('donation.show_top_count', 5)),
        ]);
        exit;
    }

    if ($action === 'pay' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        ensure_schema();
        verify_csrf();

        $amount = amount_to_int($_POST['amount_custom'] ?? '') ?: amount_to_int($_POST['amount'] ?? '');
        $min = (int)config_value('donation.min_amount', 10000);
        $max = (int)config_value('donation.max_amount', 50000000);

        if ($amount < $min || $amount > $max) {
            render('result', [
                'type' => 'error',
                'title' => 'مبلغ نامعتبر است',
                'message' => 'لطفاً مبلغی بین ' . format_money($min) . ' تا ' . format_money($max) . ' وارد کنید.',
            ]);
            exit;
        }

        if (empty($_POST['accept_terms'])) {
            render('result', [
                'type' => 'warning',
                'title' => 'پذیرش قوانین لازم است',
                'message' => 'برای ادامه پرداخت، لطفاً گزینه پذیرش قوانین حمایت را فعال کنید.',
            ]);
            exit;
        }

        $orderId = generate_order_id();
        $donorName = trim((string)($_POST['donor_name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $mobile = trim((string)($_POST['mobile'] ?? ''));
        $project = trim((string)($_POST['project'] ?? 'General open-source support'));
        $message = trim((string)($_POST['message'] ?? ''));

        $showName = !empty($_POST['show_name']) ? 1 : 0;
        $showMessage = !empty($_POST['show_message']) ? 1 : 0;
        $showAmount = !empty($_POST['show_amount']) ? 1 : 0;

        $now = date('Y-m-d H:i:s');
        $table = table_name('donations');

        $stmt = pdo()->prepare("INSERT INTO `$table`
            (order_id, donor_name, email, mobile, project, message, amount, currency, status, show_name, show_message, show_amount, accept_terms, ip_address, user_agent, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'created', ?, ?, ?, 1, ?, ?, ?, ?)");
        $stmt->execute([
            $orderId,
            $donorName ?: null,
            $email ?: null,
            $mobile ?: null,
            $project ?: null,
            $message ?: null,
            $amount,
            config_value('zarinpal.currency', 'IRT'),
            $showName,
            $showMessage,
            $showAmount,
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
            $now,
            $now,
        ]);

        $callbackUrl = base_url('?action=callback&order_id=' . rawurlencode($orderId));
        $description = config_value('zarinpal.description_prefix') . ' - ' . $project . ' - ' . $orderId;

        $payload = [
            'merchant_id' => config_value('zarinpal.merchant_id'),
            'amount' => $amount,
            'currency' => config_value('zarinpal.currency', 'IRT'),
            'callback_url' => $callbackUrl,
            'description' => $description,
            'metadata' => array_filter([
                'mobile' => $mobile ?: null,
                'email' => $email ?: null,
                'order_id' => $orderId,
            ]),
        ];

        $referrerId = trim((string)config_value('zarinpal.referrer_id', ''));
        if ($referrerId !== '') {
            $payload['referrer_id'] = $referrerId;
        }

        $response = http_json_post(zarinpal_endpoint('request'), $payload);
        $data = $response['data'] ?? [];
        $errors = $response['errors'] ?? [];

        if (!empty($data['authority']) && (int)($data['code'] ?? 0) === 100) {
            $authority = (string)$data['authority'];
            $stmt = pdo()->prepare("UPDATE `$table` SET status='pending', authority=?, request_payload=?, zarinpal_code=?, zarinpal_message=?, updated_at=? WHERE order_id=?");
            $stmt->execute([
                $authority,
                json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                (int)($data['code'] ?? 100),
                $data['message'] ?? 'OK',
                date('Y-m-d H:i:s'),
                $orderId,
            ]);

            header('Location: ' . zarinpal_endpoint('startpay') . $authority, true, 302);
            exit;
        }

        $messageText = $errors['message'] ?? $data['message'] ?? 'درخواست پرداخت توسط زرین‌پال پذیرفته نشد.';
        $stmt = pdo()->prepare("UPDATE `$table` SET status='request_failed', request_payload=?, zarinpal_code=?, zarinpal_message=?, updated_at=? WHERE order_id=?");
        $stmt->execute([
            json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            (int)($errors['code'] ?? $data['code'] ?? 0),
            $messageText,
            date('Y-m-d H:i:s'),
            $orderId,
        ]);

        render('result', [
            'type' => 'error',
            'title' => 'اتصال به درگاه انجام نشد',
            'message' => $messageText,
            'details' => config_value('app.debug') ? json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) : null,
        ]);
        exit;
    }

    if ($action === 'callback') {
        ensure_schema();

        $orderId = $_GET['order_id'] ?? '';
        $authority = $_GET['Authority'] ?? '';
        $status = $_GET['Status'] ?? '';

        if ($orderId === '' || $authority === '') {
            render('result', [
                'type' => 'error',
                'title' => 'بازگشت نامعتبر از درگاه',
                'message' => 'شناسه سفارش یا Authority در بازگشت از درگاه وجود ندارد.',
            ]);
            exit;
        }

        $table = table_name('donations');
        $stmt = pdo()->prepare("SELECT * FROM `$table` WHERE order_id=? LIMIT 1");
        $stmt->execute([$orderId]);
        $donation = $stmt->fetch();

        if (!$donation) {
            render('result', [
                'type' => 'error',
                'title' => 'سفارش پیدا نشد',
                'message' => 'تراکنش مربوط به این پرداخت در سیستم پیدا نشد.',
            ]);
            exit;
        }

        if ($status !== 'OK') {
            $stmt = pdo()->prepare("UPDATE `$table` SET status='cancelled', updated_at=? WHERE order_id=?");
            $stmt->execute([date('Y-m-d H:i:s'), $orderId]);

            render('result', [
                'type' => 'warning',
                'title' => 'پرداخت لغو شد',
                'message' => 'پرداخت توسط کاربر لغو شد یا درگاه وضعیت موفق برنگرداند.',
            ]);
            exit;
        }

        $payload = [
            'merchant_id' => config_value('zarinpal.merchant_id'),
            'amount' => (int)$donation['amount'],
            'authority' => $authority,
        ];

        $response = http_json_post(zarinpal_endpoint('verify'), $payload);
        $data = $response['data'] ?? [];
        $errors = $response['errors'] ?? [];
        $code = (int)($data['code'] ?? $errors['code'] ?? 0);

        if ($code === 100 || $code === 101) {
            $newStatus = $code === 100 ? 'paid' : 'verified_before';
            $stmt = pdo()->prepare("UPDATE `$table`
                SET status=?, ref_id=?, card_hash=?, card_pan=?, zarinpal_code=?, zarinpal_message=?, verify_payload=?, paid_at=COALESCE(paid_at, ?), updated_at=?
                WHERE order_id=?");
            $stmt->execute([
                $newStatus,
                $data['ref_id'] ?? null,
                $data['card_hash'] ?? null,
                $data['card_pan'] ?? null,
                $code,
                $data['message'] ?? 'Verified',
                json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                date('Y-m-d H:i:s'),
                date('Y-m-d H:i:s'),
                $orderId,
            ]);

            render('result', [
                'type' => 'success',
                'title' => 'پرداخت با موفقیت انجام شد',
                'message' => 'از حمایت شما ممنونم. کمک شما برای توسعه و نگهداری پروژه‌های متن‌باز استفاده می‌شود.',
                'receipt' => [
                    'order_id' => $orderId,
                    'ref_id' => $data['ref_id'] ?? '-',
                    'amount' => format_money((int)$donation['amount']),
                ],
            ]);
            exit;
        }

        $messageText = $errors['message'] ?? $data['message'] ?? 'Verify زرین‌پال پرداخت را تأیید نکرد.';
        $stmt = pdo()->prepare("UPDATE `$table` SET status='verify_failed', zarinpal_code=?, zarinpal_message=?, verify_payload=?, updated_at=? WHERE order_id=?");
        $stmt->execute([
            $code,
            $messageText,
            json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            date('Y-m-d H:i:s'),
            $orderId,
        ]);

        render('result', [
            'type' => 'error',
            'title' => 'پرداخت تأیید نشد',
            'message' => $messageText,
            'details' => config_value('app.debug') ? json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) : null,
        ]);
        exit;
    }

    if ($action === 'admin') {
        ensure_schema();
        $token = $_GET['token'] ?? '';
        if (!$token || !hash_equals((string)config_value('app.admin_token'), (string)$token)) {
            http_response_code(403);
            echo 'Forbidden';
            exit;
        }

        $table = table_name('donations');
        $stats = pdo()->query("SELECT
            COUNT(*) AS total_count,
            SUM(CASE WHEN status IN ('paid','verified_before') THEN 1 ELSE 0 END) AS paid_count,
            COALESCE(SUM(CASE WHEN status IN ('paid','verified_before') THEN amount ELSE 0 END),0) AS paid_amount
            FROM `$table`")->fetch();

        $rows = pdo()->query("SELECT id, order_id, donor_name, email, mobile, project, amount, currency, status, authority, ref_id, show_name, show_message, show_amount, created_at, paid_at FROM `$table` ORDER BY id DESC LIMIT 250")->fetchAll();

        render('admin', ['rows' => $rows, 'stats' => $stats]);
        exit;
    }

    http_response_code(404);
    render('result', [
        'type' => 'error',
        'title' => 'صفحه پیدا نشد',
        'message' => 'مسیر درخواستی وجود ندارد.',
    ]);
} catch (Throwable $e) {
    log_error($e);
    if (config_value('app.debug', false)) {
        http_response_code(500);
        echo '<pre dir="ltr">' . e($e->getMessage()) . "\n\n" . e($e->getTraceAsString()) . '</pre>';
    } else {
        http_response_code(500);
        render('result', [
            'type' => 'error',
            'title' => 'خطای داخلی',
            'message' => 'یک خطای داخلی رخ داد. تنظیمات دیتابیس، cURL، مرچنت‌کد و فایل config.php را بررسی کنید.',
        ]);
    }
}
