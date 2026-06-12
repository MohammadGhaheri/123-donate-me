# 123 Donate Me

`123 Donate Me` یک ماژول سبک PHP برای ساخت صفحه حمایت مالی / Donate است.

این پروژه برای توسعه‌دهندگان، تولیدکنندگان محتوا، مدرس‌ها، پروژه‌های متن‌باز و سایت‌های شخصی طراحی شده و با **درگاه پرداخت عادی زرین‌پال** کار می‌کند. هدف پروژه این است که بدون نیاز به فریم‌ورک سنگین، یک صفحه حمایت مالی تمیز، قابل‌نصب و قابل‌شخصی‌سازی داشته باشید.

نمونه استفاده واقعی از همین پروژه:

```text
https://bijack.ir/donate
```

---

## نمای کلی امکانات

- صفحه حمایت مالی فارسی، ساده و ریسپانسیو
- اتصال مستقیم به درگاه پرداخت عادی زرین‌پال
- ثبت کامل تراکنش‌ها در دیتابیس MySQL / MariaDB
- مبلغ‌های پیشنهادی و مبلغ دلخواه
- دریافت نام، ایمیل، موبایل، پروژه مورد حمایت و پیام حامی
- انتخاب پروژه مورد حمایت از لیست قابل تنظیم
- کنترل حریم خصوصی حامی:
  - نمایش یا عدم نمایش نام
  - نمایش یا عدم نمایش پیام
  - نمایش یا عدم نمایش مبلغ حمایت
- نمایش آخرین حمایت‌ها
- نمایش بیشترین حمایت‌ها
- صفحه نتیجه پرداخت موفق، لغوشده یا ناموفق
- پنل ساده مدیریت و مشاهده گزارش تراکنش‌ها
- آواتار قابل تنظیم از طریق فایل کانفیگ
- لینک‌های آیکن‌دار برای GitHub، LinkedIn، YouTube و وب‌سایت
- لینک سورس‌کد خود پروژه در صفحه
- ابزار تشخیص IP خروجی هاست برای تنظیم زرین‌پال
- ابزار عیب‌یابی دیتابیس، cURL، PDO و Merchant ID
- آماده نصب روی هاست‌های معمولی و cPanel
- بدون نیاز به Composer
- بدون نیاز به Laravel، Symfony یا فریم‌ورک‌های سنگین

---

## این پروژه برای چه کسانی مناسب است؟

این پروژه برای شما مناسب است اگر:

- پروژه‌های رایگان یا متن‌باز منتشر می‌کنید و می‌خواهید حمایت مالی بگیرید.
- آموزش، ابزار، افزونه، اسکریپت یا ماژول رایگان منتشر می‌کنید.
- می‌خواهید صفحه Donate روی سایت خودتان باشد، نه صرفاً یک لینک خارجی.
- می‌خواهید اطلاعات حمایت‌ها، پیام‌ها و وضعیت پرداخت‌ها در دیتابیس خودتان ذخیره شود.
- می‌خواهید از درگاه پرداخت عادی زرین‌پال استفاده کنید.
- می‌خواهید بدون راه‌اندازی فریم‌ورک، یک سیستم کوچک و قابل فهم داشته باشید.

اگر فقط می‌خواهید یک لینک ساده حمایت مالی داشته باشید و هیچ داده‌ای در سایت خودتان ذخیره نشود، سرویس‌هایی مثل Donito هم می‌توانند گزینه ساده‌تری باشند. اما اگر می‌خواهید صفحه، فرم، حامیان و گزارش‌ها تحت کنترل خودتان باشد، این پروژه مناسب‌تر است.

---

## پیش‌نیازها

روی هاست شما باید این موارد فعال باشد:

- PHP 8.0 یا بالاتر
- MySQL یا MariaDB
- افزونه `PDO`
- افزونه `pdo_mysql`
- افزونه `curl`
- امکان اتصال خروجی PHP به API زرین‌پال
- یک Merchant ID معتبر از زرین‌پال

برای بررسی سریع وضعیت هاست، بعد از نصب می‌توانید از فایل `diagnostics.php` استفاده کنید که در ادامه توضیح داده شده است.

---

## ساختار پروژه

ساختار اصلی پروژه به این شکل است:

```text
123-donate-me/
├── app/
│   └── bootstrap.php
├── config/
│   ├── config.php
│   └── config-sample.php
├── install/
│   ├── install.php
│   └── schema.sql
├── public/
│   ├── index.php
│   ├── check-ip.php
│   ├── diagnostics.php
│   ├── assets/
│   │   ├── style.css
│   │   └── README-avatar.txt
│   └── views/
│       ├── admin.php
│       ├── home.php
│       ├── layout-footer.php
│       ├── layout-header.php
│       └── result.php
├── storage/
│   └── logs/
├── index.php
├── .htaccess
├── README.md
└── LICENSE
```

---

## نصب روی هاست یا cPanel

فرض کنیم می‌خواهید صفحه Donate شما روی مسیر زیر باشد:

```text
https://example.com/donate/
```

کل محتویات پروژه را در مسیر زیر آپلود کنید:

```text
public_html/donate/
```

ساختار نهایی روی هاست باید این‌طور باشد:

```text
public_html/donate/
├── index.php
├── .htaccess
├── app/
├── config/
├── install/
├── public/
└── storage/
```

بعد از آپلود، فایل کانفیگ را تنظیم کنید:

```text
public_html/donate/config/config.php
```

اگر فایل `config.php` وجود نداشت، از روی `config-sample.php` یک کپی بسازید:

```text
config-sample.php → config.php
```

---

## تنظیم فایل config.php

همه تنظیمات اصلی پروژه در این فایل است:

```text
config/config.php
```

### 1. تنظیمات عمومی برنامه

```php
'app' => [
    'name' => 'حمایت از پروژه‌های متن‌باز',
    'tagline' => 'اگر این پروژه‌ها برای شما مفید بوده، می‌توانید با یک حمایت کوچک به ادامه توسعه آن‌ها کمک کنید.',
    'base_url' => 'https://example.com/donate',
    'timezone' => 'Asia/Tehran',
    'admin_token' => 'CHANGE_THIS_LONG_RANDOM_TOKEN',
    'debug' => false,
],
```

مهم‌ترین گزینه این بخش `base_url` است.

اگر پروژه را روی این آدرس نصب کرده‌اید:

```text
https://example.com/donate/
```

باید مقدار `base_url` این باشد:

```php
'base_url' => 'https://example.com/donate',
```

بدون اسلش انتهایی.

### 2. تنظیمات دیتابیس

```php
'database' => [
    'host' => 'localhost',
    'port' => 3306,
    'name' => 'DATABASE_NAME',
    'user' => 'DATABASE_USER',
    'pass' => 'DATABASE_PASSWORD',
    'charset' => 'utf8mb4',
    'prefix' => 'donate_',
],
```

اگر از cPanel استفاده می‌کنید، نام دیتابیس و یوزر معمولاً پیشوند نام کاربری هاست را دارد. مثلاً:

```text
cpuser_donate
cpuser_donate_user
```

با prefix پیش‌فرض `donate_`، جدول اصلی پروژه این نام را خواهد داشت:

```text
donate_donations
```

می‌توانید prefix را تغییر دهید تا با جدول‌های سایت اصلی تداخل نداشته باشد.

### 3. تنظیمات زرین‌پال

```php
'zarinpal' => [
    'merchant_id' => 'YOUR_ZARINPAL_MERCHANT_ID',
    'currency' => 'IRT',
    'sandbox' => false,
    'description_prefix' => 'Donation for open-source modules',
    'referrer_id' => '',
],
```

توضیح گزینه‌ها:

| گزینه | توضیح |
|---|---|
| `merchant_id` | مرچنت‌کد واقعی زرین‌پال |
| `currency` | واحد پول. معمولاً `IRT` برای تومان |
| `sandbox` | برای حالت واقعی `false` باشد |
| `description_prefix` | متن اولیه توضیح تراکنش |
| `referrer_id` | معمولاً خالی بماند |

### تفاوت callback_url و referrer_id

`callback_url` همان آدرس برگشت از درگاه است. این پروژه callback را خودش از روی `base_url` می‌سازد و لازم نیست در config مقدار جداگانه‌ای برای آن وارد کنید.

نمونه callback ساخته‌شده:

```text
https://example.com/donate/?action=callback&order_id=DON-...
```

اما `referrer_id` چیز دیگری است و برای اکثر نصب‌ها لازم نیست. آن را خالی بگذارید:

```php
'referrer_id' => '',
```

---

## نصب جدول دیتابیس

بعد از تنظیم `config.php`، این آدرس را در مرورگر باز کنید:

```text
https://example.com/donate/install/install.php
```

اگر همه چیز درست باشد، جدول دیتابیس ساخته یا بررسی می‌شود.

بعد از نصب موفق، برای امنیت این پوشه را حذف کنید:

```text
public_html/donate/install/
```

---

## Callback URL زرین‌پال

در پرداخت عادی زرین‌پال، callback داخل همان درخواست پرداخت ارسال می‌شود. این پروژه هنگام ساخت درخواست پرداخت، callback را خودش می‌فرستد.

اگر مسیر نصب شما این است:

```text
https://example.com/donate/
```

Callback پایه این پروژه این خواهد بود:

```text
https://example.com/donate/?action=callback
```

در درخواست واقعی، پروژه `order_id` را هم به callback اضافه می‌کند:

```text
https://example.com/donate/?action=callback&order_id=DON-...
```

اگر سایت اصلی شما هم از همان Merchant ID استفاده می‌کند، معمولاً مشکلی نیست؛ چون هر درخواست پرداخت، callback خودش را ارسال می‌کند.

---

## اجرای تست اولیه

بعد از نصب، صفحه اصلی را باز کنید:

```text
https://example.com/donate/
```

اگر صفحه باز شد ولی پرداخت انجام نشد، اول ابزارهای عیب‌یابی را بررسی کنید.

---

## ابزار بررسی IP خروجی هاست

اگر زرین‌پال خطای زیر را داد:

```text
Terminal ip not valid
```

یا خطای مشابه مربوط به IP/Terminal دریافت کردید، این آدرس را باز کنید:

```text
https://example.com/donate/public/check-ip.php
```

این فایل IP خروجی PHP هاست شما را نمایش می‌دهد. همان IP را باید در پنل زرین‌پال برای ترمینال/درگاه مربوط بررسی یا ثبت کنید.

توجه کنید که IP دامنه همیشه با IP خروجی PHP یکی نیست. برای زرین‌پال، معمولاً IP خروجی درخواست API مهم‌تر است.

بعد از پایان تست، این فایل را حذف کنید:

```text
public/check-ip.php
```

---

## ابزار عیب‌یابی فنی

برای بررسی وضعیت فنی هاست:

```text
https://example.com/donate/public/diagnostics.php
```

این صفحه موارد زیر را بررسی می‌کند:

- وجود فایل `config.php`
- فعال بودن PDO
- فعال بودن `pdo_mysql`
- فعال بودن cURL
- اتصال دیتابیس
- وجود جدول Donate
- تنظیم بودن Merchant ID
- IP خروجی PHP

بعد از پایان نصب و تست، این فایل را حذف کنید:

```text
public/diagnostics.php
```

---

## پنل مدیریت

در `config.php` مقدار `admin_token` را تغییر دهید:

```php
'admin_token' => 'یک_توکن_طولانی_و_غیرقابل_حدس',
```

بعد پنل مدیریت را از این مسیر باز کنید:

```text
https://example.com/donate/?action=admin&token=YOUR_ADMIN_TOKEN
```

در پنل مدیریت می‌توانید ببینید:

- تعداد کل تراکنش‌ها
- تعداد پرداخت‌های موفق
- مجموع مبلغ پرداخت موفق
- سفارش‌ها
- وضعیت پرداخت
- مبلغ
- پروژه انتخاب‌شده
- Ref ID زرین‌پال
- تاریخ ایجاد و پرداخت

این پنل ساده است و برای گزارش سریع طراحی شده، نه مدیریت پیشرفته کاربران.

---

## وضعیت‌های تراکنش

در جدول دیتابیس، وضعیت تراکنش‌ها ممکن است یکی از این موارد باشد:

| وضعیت | معنی |
|---|---|
| `created` | سفارش در سایت ساخته شده |
| `pending` | درخواست پرداخت ساخته شده و کاربر به زرین‌پال منتقل شده |
| `paid` | پرداخت موفق و verify شده |
| `verified_before` | پرداخت قبلاً verify شده بود |
| `cancelled` | کاربر پرداخت را لغو کرده یا Status موفق نبوده |
| `request_failed` | درخواست پرداخت به زرین‌پال ناموفق بوده |
| `verify_failed` | پرداخت در مرحله verify تأیید نشده |

---

## تغییر آواتار بالای صفحه

اگر مقدار `avatar_image` خالی باشد، متن `avatar_text` نمایش داده می‌شود:

```php
'avatar_text' => 'MG',
'avatar_image' => '',
```

برای استفاده از عکس، تصویر را در این مسیر آپلود کنید:

```text
public/assets/avatar.jpg
```

بعد در `config.php` مقدار را این‌طور تنظیم کنید:

```php
'avatar_image' => 'public/assets/avatar.jpg',
```

یا از لینک مستقیم استفاده کنید:

```php
'avatar_image' => 'https://example.com/avatar.jpg',
```

---

## تنظیم لینک‌های پروفایل

لینک‌ها از بخش `profile` در `config.php` خوانده می‌شوند:

```php
'profile' => [
    'name' => 'Mohammad Ghaheri',
    'handle' => 'MohammadGhaheri',
    'avatar_text' => 'MG',
    'avatar_image' => '',
    'github' => 'https://github.com/MohammadGhaheri',
    'linkedin' => 'https://ir.linkedin.com/in/mohammadghaheri',
    'youtube_fa' => 'https://www.youtube.com/@MohammadGhaheri',
    'youtube_en' => 'https://www.youtube.com/@MohammadGhaheriData',
    'website' => 'https://example.com',
    'project_github' => 'https://github.com/MohammadGhaheri/123-donate-me',
    'email' => 'you@example.com',
],
```

برای سایت‌های معروف، آیکن استاندارد نمایش داده می‌شود:

- GitHub
- LinkedIn
- YouTube
- Website
- Source Code

برای وب‌سایت، آیکن وب نمایش داده می‌شود و متن دکمه از دامنه لینک ساخته می‌شود.

---

## تنظیم پروژه‌های قابل حمایت

در `config.php` می‌توانید لیست پروژه‌ها را تغییر دهید:

```php
'projects' => [
    '123 PowerBI Persian Calendar Slicer',
    'PersianTextToSpeach Asterisk AGI',
    'TelegramBot for cPanel',
    'General open-source support',
],
```

این‌ها فقط نمونه هستند. می‌توانید آن‌ها را با پروژه‌های خودتان جایگزین کنید.

---

## تنظیم مبلغ‌ها

```php
'donation' => [
    'min_amount' => 10000,
    'max_amount' => 50000000,
    'default_amounts' => [50000, 100000, 200000, 500000],
    'default_selected_amount' => 100000,
],
```

اگر `currency` برابر `IRT` باشد، این مبلغ‌ها تومان هستند.

---

## نکات امنیتی مهم

بعد از نصب و تست، این مسیرها را حذف کنید:

```text
install/
public/check-ip.php
public/diagnostics.php
```

در محیط واقعی:

```php
'debug' => false,
```

نگه دارید.

مقدار `admin_token` را ساده نگذارید. نمونه بد:

```text
123456
admin
test
```

نمونه بهتر:

```text
d7f1b8a2b9c44d2e9f7a0f3c6e8a1234
```

اطلاعات واقعی دیتابیس، Merchant ID و token ادمین را در مخزن عمومی منتشر نکنید.

---

## تفاوت این پروژه با Donito

Donito یک سرویس آماده برای دریافت حمایت مالی است. اگر از Donito استفاده کنید، پرداخت و گزارش‌ها داخل سرویس Donito مدیریت می‌شوند.

اما در این پروژه:

- صفحه Donate روی سایت خودتان است.
- اطلاعات حمایت‌ها در دیتابیس خودتان ذخیره می‌شود.
- ظاهر و متن‌ها قابل تغییر است.
- می‌توانید آخرین حمایت‌ها و بیشترین حمایت‌ها را در صفحه خودتان نشان دهید.
- پرداخت با درگاه عادی زرین‌پال انجام می‌شود.

پس اگر کنترل بیشتر می‌خواهید، این پروژه مناسب‌تر است. اگر فقط یک لینک سریع می‌خواهید، سرویس‌های آماده ساده‌تر هستند.

---

## خطاهای رایج

### 1. صفحه بدون استایل باز می‌شود

احتمالاً `base_url` اشتباه است یا مسیر پروژه درست آپلود نشده.

بررسی کنید:

```php
'base_url' => 'https://example.com/donate',
```

و فایل CSS در این مسیر باز شود:

```text
https://example.com/donate/public/assets/style.css
```

### 2. خطای دیتابیس

`diagnostics.php` را اجرا کنید و مقادیر دیتابیس در `config.php` را بررسی کنید.

### 3. خطای cURL

افزونه cURL روی هاست فعال نیست. باید از تنظیمات PHP هاست یا پشتیبانی هاست فعال شود.

### 4. خطای Terminal ip not valid

IP خروجی PHP را از `check-ip.php` بگیرید و در تنظیمات زرین‌پال بررسی کنید.

### 5. برگشت از زرین‌پال انجام می‌شود ولی verify موفق نیست

موارد زیر را چک کنید:

- `merchant_id`
- `currency`
- مبلغ ارسالی
- مقدار `order_id`
- جدول دیتابیس
- فعال بودن cURL
- لاگ‌های `storage/logs/error.log`

---

## توسعه و سفارشی‌سازی

برای تغییر ظاهر:

```text
public/assets/style.css
```

برای تغییر صفحه اصلی:

```text
public/views/home.php
```

برای تغییر هدر و لینک‌های بالای صفحه:

```text
public/views/layout-header.php
```

برای تغییر منطق پرداخت:

```text
public/index.php
```

برای تغییر توابع مشترک، دیتابیس و زرین‌پال:

```text
app/bootstrap.php
```

---

## فایل‌های مهم

| فایل | کاربرد |
|---|---|
| `config/config.php` | تنظیمات واقعی نصب |
| `config/config-sample.php` | نمونه تنظیمات |
| `app/bootstrap.php` | توابع اصلی پروژه |
| `public/index.php` | کنترلر اصلی صفحه و پرداخت |
| `install/install.php` | نصب جدول دیتابیس |
| `public/check-ip.php` | نمایش IP خروجی هاست |
| `public/diagnostics.php` | عیب‌یابی نصب |
| `public/assets/style.css` | استایل صفحه |
| `storage/logs/error.log` | لاگ خطاها |

---

## لایسنس

این پروژه با لایسنس MIT منتشر شده است.

---

## حمایت مالی از توسعه‌دهنده

اگر این پروژه یا سایر ابزارهای من برای شما مفید بود، می‌توانید از توسعه، نگهداری و انتشار نسخه‌های بعدی حمایت کنید:

```text
https://bijack.ir/donate
```
