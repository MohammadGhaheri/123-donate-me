# 123 Donate Me

`123 Donate Me` یک ماژول کوچک و مستقل PHP برای ساخت صفحه حمایت مالی / Donate است. این پروژه برای استفاده روی سایت‌هایی مثل `bijack.ir/donate` طراحی شده و با درگاه پرداخت عادی زرین‌پال کار می‌کند.

هدف پروژه این است که یک صفحه ساده، شیک و قابل‌نصب برای حمایت از پروژه‌های متن‌باز، ابزارهای رایگان، آموزش‌ها و ماژول‌های GitHub داشته باشید؛ بدون نیاز به فریم‌ورک سنگین.

---

## امکانات

- فرم حمایت مالی با طراحی ساده و ریسپانسیو
- اتصال مستقیم به درگاه پرداخت عادی زرین‌پال
- ثبت تراکنش‌ها در دیتابیس MySQL
- مبلغ‌های پیشنهادی و مبلغ دلخواه
- نام، ایمیل، موبایل، پروژه مورد حمایت و پیام حامی
- کنترل حریم خصوصی حامی:
  - نمایش یا عدم نمایش نام
  - نمایش یا عدم نمایش پیام
  - نمایش یا عدم نمایش مبلغ
- نمایش آخرین حمایت‌ها
- نمایش بیشترین حمایت‌ها
- صفحه نتیجه پرداخت موفق، لغوشده یا ناموفق
- پنل ساده مدیریت و گزارش تراکنش‌ها
- آواتار قابل تنظیم از طریق `config.php`
- لینک‌های آیکن‌دار برای GitHub، LinkedIn، YouTube و وب‌سایت
- لینک سورس‌کد همین پروژه در صفحه
- ابزار عیب‌یابی دیتابیس، cURL، PDO و Merchant ID
- ابزار نمایش IP خروجی هاست برای تنظیم زرین‌پال
- آماده نصب روی cPanel
- بدون نیاز به Composer یا فریم‌ورک

---

## پیش‌نیازها

- PHP 8 یا بالاتر
- MySQL یا MariaDB
- فعال بودن افزونه‌های `PDO`, `pdo_mysql`, `curl`
- یک Merchant ID معتبر از زرین‌پال
- هاستی که IP خروجی آن برای ترمینال زرین‌پال قابل قبول باشد

---

## مسیر پیشنهادی نصب

اگر می‌خواهید صفحه روی این مسیر باشد:

```text
https://bijack.ir/donate/
```

کل فایل‌ها را داخل این مسیر آپلود کنید:

```text
public_html/donate/
```

ساختار نهایی باید این‌طور باشد:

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

---

## تنظیمات اصلی

فایل زیر را باز کنید:

```text
config/config.php
```

### آدرس پایه

```php
'base_url' => 'https://bijack.ir/donate',
```

برای دامنه دیگر، همین مقدار را عوض کنید:

```php
'base_url' => 'https://your-domain.com/donate',
```

### دیتابیس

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

جدول اصلی با prefix پیش‌فرض این نام را خواهد داشت:

```text
donate_donations
```

### زرین‌پال

```php
'zarinpal' => [
    'merchant_id' => 'YOUR_ZARINPAL_MERCHANT_ID',
    'currency' => 'IRT',
    'sandbox' => false,
],
```

`IRT` یعنی تومان. اگر حساب یا پیاده‌سازی شما ریالی است، مقدار را به `IRR` تغییر دهید.

---

## Callback URL

در مدل API عادی زرین‌پال، callback داخل همان درخواست پرداخت ارسال می‌شود. این پروژه callback را به‌صورت زیر می‌سازد:

```text
https://bijack.ir/donate/?action=callback&order_id=DON-...
```

بنابراین Callback پایه شما این است:

```text
https://bijack.ir/donate/?action=callback
```

اگر از همان Merchant ID سایت اصلی استفاده می‌کنید، پرداخت‌های Donate و پرداخت‌های اصلی سایت می‌توانند callbackهای متفاوت خودشان را در درخواست جداگانه ارسال کنند.

---

## نصب جدول دیتابیس

بعد از تنظیم `config.php`، این آدرس را باز کنید:

```text
https://bijack.ir/donate/install/install.php
```

بعد از نصب موفق، برای امنیت این پوشه را حذف کنید:

```text
install/
```

---

## عیب‌یابی

### بررسی IP خروجی هاست

برای خطای‌هایی مثل `Terminal ip not valid` این آدرس را باز کنید:

```text
https://bijack.ir/donate/public/check-ip.php
```

IP نمایش‌داده‌شده را در پنل زرین‌پال برای ترمینال خود بررسی یا ثبت کنید.

### بررسی تنظیمات فنی

```text
https://bijack.ir/donate/public/diagnostics.php
```

این صفحه موارد زیر را بررسی می‌کند:

- وجود `config.php`
- فعال بودن PDO
- فعال بودن pdo_mysql
- فعال بودن cURL
- اتصال دیتابیس
- وجود جدول Donate
- تنظیم بودن Merchant ID
- IP خروجی PHP

بعد از پایان نصب و تست، این دو فایل را حذف کنید:

```text
public/check-ip.php
public/diagnostics.php
```

---

## پنل مدیریت

در `config.php` مقدار زیر را تغییر دهید:

```php
'admin_token' => 'CHANGE_THIS_LONG_RANDOM_TOKEN',
```

بعد پنل مدیریت را با این آدرس باز کنید:

```text
https://bijack.ir/donate/?action=admin&token=YOUR_ADMIN_TOKEN
```

در این پنل می‌توانید تراکنش‌ها، وضعیت پرداخت، مبلغ‌ها، Ref ID زرین‌پال و اطلاعات ثبت‌شده را ببینید.

---

## تغییر آواتار

اگر مقدار `avatar_image` خالی باشد، متن `MG` نمایش داده می‌شود:

```php
'avatar_text' => 'MG',
'avatar_image' => '',
```

برای نمایش عکس خودتان، عکس را اینجا آپلود کنید:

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

## لینک‌های پروفایل

لینک‌های بالای صفحه از بخش `profile` در `config.php` خوانده می‌شوند:

```php
'profile' => [
    'name' => 'Mohammad Ghaheri',
    'github' => 'https://github.com/MohammadGhaheri',
    'linkedin' => 'https://ir.linkedin.com/in/mohammadghaheri',
    'youtube_fa' => 'https://www.youtube.com/@MohammadGhaheri',
    'youtube_en' => 'https://www.youtube.com/@MohammadGhaheriData',
    'website' => 'https://bijack.ir',
    'project_github' => 'https://github.com/MohammadGhaheri/123-donate-me',
],
```

برای سایت‌های معروف، آیکن استاندارد نمایش داده می‌شود. برای وب‌سایت، آیکن وب و دامنه سایت نمایش داده می‌شود. برای سورس‌کد پروژه، لینک `Source Code` نمایش داده می‌شود.

---

## نکته مهم برای انتشار روی GitHub

فایل زیر حاوی اطلاعات محرمانه واقعی است و نباید روی GitHub قرار بگیرد:

```text
config/config.php
```

در این پروژه، داخل `.gitignore` قرار داده شده است. برای انتشار، از فایل نمونه استفاده کنید:

```text
config/config-sample.php
```

اگر پروژه را برای اولین بار روی GitHub می‌گذارید، بهتر است قبل از commit کردن، مطمئن شوید داخل `config/config.php` هیچ Merchant ID، رمز دیتابیس یا token واقعی وجود ندارد.

---

## پیشنهاد نام مخزن

```text
123-donate-me
```

آدرس پیشنهادی:

```text
https://github.com/MohammadGhaheri/123-donate-me
```

---

## دستورات پیشنهادی برای push روی GitHub

داخل پوشه پروژه:

```bash
git init
git add .
git commit -m "Initial release of 123 Donate Me"
git branch -M main
git remote add origin https://github.com/MohammadGhaheri/123-donate-me.git
git push -u origin main
```

اگر قبلاً remote ساخته شده است:

```bash
git remote set-url origin https://github.com/MohammadGhaheri/123-donate-me.git
git push -u origin main
```

---

## امنیت

- پوشه `install` را بعد از نصب حذف کنید.
- فایل‌های `public/check-ip.php` و `public/diagnostics.php` را بعد از تست حذف کنید.
- مقدار `admin_token` را طولانی و غیرقابل حدس انتخاب کنید.
- `debug` را در محیط واقعی روی `false` بگذارید.
- اطلاعات دیتابیس و Merchant ID را در GitHub منتشر نکنید.

---

## لایسنس

MIT License
