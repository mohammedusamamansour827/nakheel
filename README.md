# 🌴 عقارات النخيل — Nakheel Compound Real Estate Platform

بوابة عقارية متكاملة لكمبوند النخيل، التجمع الأول، القاهرة الجديدة.

---

## 📋 متطلبات النظام

- PHP 8.3+
- MySQL 8.0+
- Composer 2.x
- Node.js 20+ (اختياري للـ assets)

---

## 🚀 خطوات التثبيت

### 1. نسخ المشروع وتثبيت الحزم

```bash
cd nakheel-compound
composer install
```

### 2. إعداد ملف البيئة

```bash
cp .env.example .env
php artisan key:generate
```

### 3. تعديل .env

افتح `.env` وعدّل معلومات قاعدة البيانات:

```env
DB_DATABASE=nakheel_db
DB_USERNAME=root
DB_PASSWORD=your_password

MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your@email.com
MAIL_PASSWORD=your-password
MAIL_FROM_ADDRESS=noreply@nakheel.com
MAIL_FROM_NAME="عقارات النخيل"
```

### 4. إنشاء قاعدة البيانات

```sql
CREATE DATABASE nakheel_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. تشغيل الـ Migrations والـ Seeders

```bash
php artisan migrate --seed
```

### 6. ربط مجلد Storage

```bash
php artisan storage:link
```

### 7. تشغيل الخادم المحلي

```bash
php artisan serve
```

افتح المتصفح على: **http://localhost:8000**

---

## 🔑 بيانات الدخول الافتراضية

| الحساب | البريد الإلكتروني | كلمة المرور |
|--------|------------------|-------------|
| مدير النظام | admin@nakheel.com | password |
| مستخدم عادي | ahmed@example.com | password |

---

## 🗂️ هيكل المشروع

```
nakheel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php
│   │   │   ├── PropertyController.php
│   │   │   ├── FavoriteController.php
│   │   │   ├── CompareController.php
│   │   │   ├── AlertController.php
│   │   │   ├── ProfileController.php
│   │   │   ├── LanguageController.php
│   │   │   ├── Auth/
│   │   │   └── Admin/
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php
│   │       └── SetLocale.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Property.php
│   │   ├── PropertyImage.php
│   │   ├── Favorite.php
│   │   ├── Alert.php
│   │   └── PropertyView.php
│   └── Mail/
│       └── PropertyAlertMail.php
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── css/
│   │   ├── nakheel.css       ← Main premium CSS
│   │   └── admin.css         ← Admin panel CSS
│   ├── js/
│   │   └── nakheel.js        ← Main JS
│   └── images/
│       └── compound-gate.jpg ← Hero background photo
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php     ← Main layout
│   │   ├── admin.blade.php   ← Admin layout
│   │   ├── navbar.blade.php
│   │   └── footer.blade.php
│   ├── pages/
│   │   ├── home.blade.php
│   │   ├── compare.blade.php
│   │   ├── favorites.blade.php
│   │   ├── alerts.blade.php
│   │   ├── profile.blade.php
│   │   └── price-intelligence.blade.php
│   ├── properties/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── admin/
│   │   ├── dashboard.blade.php
│   │   ├── properties/
│   │   └── users/
│   ├── auth/
│   │   ├── login.blade.php
│   │   ├── register.blade.php
│   │   ├── forgot-password.blade.php
│   │   └── reset-password.blade.php
│   ├── components/
│   │   ├── property-card.blade.php
│   │   └── pagination.blade.php
│   └── emails/
│       └── property-alert.blade.php
├── lang/
│   ├── ar/app.php
│   └── en/app.php
└── routes/
    ├── web.php
    └── auth.php
```

---

## 🌍 دعم اللغتين

تبديل اللغة يتم عبر الرابط:
- `/lang/ar` → العربية (RTL)
- `/lang/en` → English (LTR)

---

## 🔧 أوامر مفيدة

```bash
# مسح الـ Cache بعد أي تعديل
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# تشغيل الـ Queue لإرسال التنبيهات
php artisan queue:work

# إعادة تشغيل البيانات التجريبية
php artisan migrate:fresh --seed
```

---

## 🌐 النشر على الإنتاج (Production)

```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link
```

### Nginx Config

```nginx
server {
    listen 80;
    server_name nakheel.com www.nakheel.com;
    root /var/www/nakheel/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## 📦 الحزم المستخدمة

| الحزمة | الاستخدام |
|--------|-----------|
| laravel/framework ^12 | الإطار الأساسي |
| laravel/breeze ^2 | نظام المصادقة |
| spatie/laravel-sluggable | روابط SEO-friendly |
| Bootstrap 5.3 RTL | واجهة المستخدم |
| Alpine.js 3 | التفاعلية |
| Chart.js 4 | الرسوم البيانية |
| Bootstrap Icons | الأيقونات |

---

## 📸 الصور

صورة بوابة الكمبوند موجودة في:
```
public/images/compound-gate.jpg
```
وتُستخدم كخلفية بانورامية لقسم الـ Hero في الصفحة الرئيسية.

---

**© 2025 عقارات النخيل · كمبوند النخيل، التجمع الأول، القاهرة الجديدة**
