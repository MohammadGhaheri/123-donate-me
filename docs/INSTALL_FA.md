# راهنمای نصب 123 Donate Me

این فایل خلاصه مراحل نصب است. توضیحات کامل‌تر در README.md آمده است.

## 1. آپلود فایل‌ها

اگر آدرس مورد نظر شما این است:

```text
https://example.com/donate/
```

فایل‌ها را در مسیر زیر آپلود کنید:

```text
public_html/donate/
```

## 2. تنظیم config.php

فایل زیر را ویرایش کنید:

```text
config/config.php
```

مقادیر اصلی:

```php
'base_url' => 'https://example.com/donate',
```

```php
'database' => [
    'host' => 'localhost',
    'name' => 'DATABASE_NAME',
    'user' => 'DATABASE_USER',
    'pass' => 'DATABASE_PASSWORD',
],
```

```php
'zarinpal' => [
    'merchant_id' => 'YOUR_ZARINPAL_MERCHANT_ID',
    'currency' => 'IRT',
    'sandbox' => false,
],
```

## 3. نصب دیتابیس

```text
https://example.com/donate/install/install.php
```

## 4. حذف فایل‌های نصب و عیب‌یابی

بعد از نصب موفق:

```text
install/
public/check-ip.php
public/diagnostics.php
```

## 5. تست پرداخت

صفحه را باز کنید:

```text
https://example.com/donate/
```

یک پرداخت کوچک تستی انجام دهید و پنل زرین‌پال و پنل مدیریت پروژه را بررسی کنید.
