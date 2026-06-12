<?php
/**
 * 123 Donate Me - Sample configuration file
 *
 * برای نصب:
 * 1. از این فایل یک کپی با نام config.php بسازید.
 * 2. مقادیر دیتابیس، base_url و merchant_id را تنظیم کنید.
 */
return [
    'app' => [
        'name' => 'حمایت از پروژه‌های متن‌باز',
        'tagline' => 'اگر این پروژه‌ها برای شما مفید بوده، می‌توانید با یک حمایت کوچک به ادامه توسعه آن‌ها کمک کنید.',
        'base_url' => 'https://example.com/donate', // بدون اسلش انتهایی
        'timezone' => 'Asia/Tehran',
        'admin_token' => 'CHANGE_THIS_LONG_RANDOM_TOKEN',
        'debug' => false,
    ],

    'database' => [
        'host' => 'localhost',
        'port' => 3306,
        'name' => 'DATABASE_NAME',
        'user' => 'DATABASE_USER',
        'pass' => 'DATABASE_PASSWORD',
        'charset' => 'utf8mb4',
        'prefix' => 'donate_',
    ],

    'zarinpal' => [
        'merchant_id' => 'YOUR_ZARINPAL_MERCHANT_ID',
        'currency' => 'IRT', // IRT = تومان، IRR = ریال
        'sandbox' => false,
        'description_prefix' => 'Donation for open-source modules',
        'referrer_id' => '',
    ],

    'donation' => [
        'min_amount' => 10000,
        'max_amount' => 50000000,
        'default_amounts' => [50000, 100000, 200000, 500000],
        'default_selected_amount' => 100000,
        'projects' => [
            '123 PowerBI Persian Calendar Slicer',
            'PersianTextToSpeach Asterisk AGI',
            'TelegramBot for cPanel',
            'General open-source support',
        ],
        'show_recent_count' => 5,
        'show_top_count' => 5,
    ],

    'profile' => [
        'name' => 'Your Name',
        'handle' => 'YourHandle',
        'avatar_text' => 'YN',
        'avatar_image' => '', // مثال: public/assets/avatar.jpg یا https://example.com/avatar.jpg
        'github' => 'https://github.com/your-username',
        'linkedin' => 'https://www.linkedin.com/in/your-profile',
        'youtube_fa' => 'https://www.youtube.com/@YourPersianChannel',
        'youtube_en' => 'https://www.youtube.com/@YourEnglishChannel',
        'website' => 'https://example.com',
        'project_github' => 'https://github.com/MohammadGhaheri/123-donate-me',
        'email' => 'you@example.com',
    ],
];
