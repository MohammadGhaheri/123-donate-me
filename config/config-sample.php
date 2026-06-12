<?php
/**
 * Bijack Donate - Production configuration
 *
 * نصب پیشنهادی:
 * public_html/donate/
 *
 * پس از آپلود، فقط مقادیر DATABASE و ZARINPAL را تنظیم کنید.
 */
return [
    'app' => [
        'name' => 'حمایت از پروژه‌های متن‌باز محمد قاهری',
        'tagline' => 'اگر ابزارها و ماژول‌های من در GitHub برای شما مفید بوده، می‌توانید با یک حمایت کوچک به ادامه توسعه، رفع باگ و مستندسازی آن‌ها کمک کنید.',
        'base_url' => 'https://bijack.ir/donate',
        'timezone' => 'Asia/Tehran',
        'admin_token' => 'CHANGE_THIS_LONG_RANDOM_TOKEN',
        'debug' => false,
    ],

    'database' => [
        'host' => 'localhost',
        'port' => 3306,
        'name' => 'BIJACK_DATABASE_NAME',
        'user' => 'BIJACK_DATABASE_USER',
        'pass' => 'BIJACK_DATABASE_PASSWORD',
        'charset' => 'utf8mb4',
        'prefix' => 'donate_',
    ],

    'zarinpal' => [
        'merchant_id' => 'BIJACK_ZARINPAL_MERCHANT_ID',
        'currency' => 'IRT', // IRT = تومان، IRR = ریال
        'sandbox' => false,
        'description_prefix' => 'Donation for Mohammad Ghaheri open-source modules',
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
        'name' => 'Mohammad Ghaheri',
        'handle' => 'MohammadGhaheri',
        'avatar_text' => 'MG',
        'avatar_image' => '', // مثال: public/assets/avatar.jpg یا https://example.com/avatar.jpg
        'github' => 'https://github.com/MohammadGhaheri',
        'linkedin' => 'https://ir.linkedin.com/in/mohammadghaheri',
        'youtube_fa' => 'https://www.youtube.com/@MohammadGhaheri',
        'youtube_en' => 'https://www.youtube.com/@MohammadGhaheriData',
        'website' => 'https://bijack.ir',
        'project_github' => 'https://github.com/MohammadGhaheri/123-donate-me',
        'email' => 'mohammad.ghaheri@gmail.com',
    ],
];
