# تعليمات التثبيت والتشغيل

## المتطلبات الأساسية
- PHP 8.1 أو أحدث
- MySQL 5.7 أو أحدث
- Composer
- XAMPP (أو أي سيرفر ويب)

## خطوات التثبيت السريعة

### 1. التحضير
```bash
# تأكد من أن XAMPP قيد التشغيل (Apache و MySQL)
# ثم الدخول إلى مجلد المشروع
cd c:\xampp\htdocs\staje\ 2emme\2emme
```

### 2. التثبيت الأول
```bash
# تثبيت المتطلبات (تم بالفعل)
composer install

# إنشاء قاعدة البيانات (تم بالفعل)
c:\xampp\mysql\bin\mysql -u root -e "CREATE DATABASE certificates_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# تشغيل الترحيلات والبيانات الافتراضية (تم بالفعل)
php artisan migrate --seed
```

### 3. تشغيل التطبيق

#### الطريقة 1: استخدام PHP Artisan Serve
```bash
cd c:\xampp\htdocs\staje\ 2emme\2emme
php artisan serve
```
ثم اذهب إلى: http://localhost:8000

#### الطريقة 2: استخدام XAMPP Apache
1. انسخ المشروع إلى: `c:\xampp\htdocs\2emme`
2. اذهب إلى: http://localhost/2emme

## بيانات الدخول

```
البريد الإلكتروني: admin@test.com
كلمة المرور: password123
```

## الميزات الرئيسية المتوفرة

✅ لوحة تحكم كاملة
✅ إدارة الموظفين (إضافة، تعديل، حذف، بحث)
✅ 9 أنواع من الشواهد الإدارية
✅ إنشاء شواهد تلقائية
✅ معاينة وطباعة PDF
✅ إعدادات قابلة للتخصيص
✅ دعم العربية الكامل
✅ تصميم حديث وسهل الاستخدام

## الملفات الرئيسية التي تم إنشاؤها

### Models
- `app/Models/Employee.php` - موديل الموظف
- `app/Models/CertificateType.php` - أنواع الشواهد
- `app/Models/CertificateTemplate.php` - قوالب الشواهد
- `app/Models/GeneratedCertificate.php` - الشواهد المُنتَجة
- `app/Models/Setting.php` - الإعدادات

### Controllers
- `app/Http/Controllers/AuthController.php` - التحقق والدخول
- `app/Http/Controllers/DashboardController.php` - لوحة التحكم
- `app/Http/Controllers/EmployeeController.php` - إدارة الموظفين
- `app/Http/Controllers/CertificateController.php` - إدارة الشواهد
- `app/Http/Controllers/SettingsController.php` - الإعدادات

### Views/Blade Templates
- `resources/views/layouts/app.blade.php` - القالب الرئيسي
- `resources/views/auth/login.blade.php` - صفحة الدخول
- `resources/views/dashboard/index.blade.php` - لوحة التحكم
- `resources/views/employees/` - صفحات إدارة الموظفين
- `resources/views/certificates/` - صفحات الشواهد
- `resources/views/settings/` - صفحات الإعدادات

### CSS & JavaScript
- `public/css/style.css` - الأنماط المخصصة
- `public/js/script.js` - السكريبتات والوظائف

### Migrations
- `database/migrations/2024_01_01_000001_create_employees_table.php`
- `database/migrations/2024_01_01_000002_create_certificate_types_table.php`
- `database/migrations/2024_01_01_000003_create_certificate_templates_table.php`
- `database/migrations/2024_01_01_000004_create_generated_certificates_table.php`
- `database/migrations/2024_01_01_000005_create_settings_table.php`

### Seeders
- `database/seeders/CertificateTypeSeeder.php` - بيانات أنواع الشواهد
- `database/seeders/EmployeeSeeder.php` - بيانات موظفين افتراضية
- `database/seeders/SettingSeeder.php` - الإعدادات الافتراضية

## الرسائل المتوقعة عند التشغيل

عند تشغيل التطبيق، ستحصل على:

```
   INFO  Application running on [http://localhost:8000]

   Press Ctrl+C to quit
```

هذا يعني أن التطبيق يعمل بنجاح!

## استكشاف المشاكل

### 1. خطأ: "Unknown database"
```bash
# تحقق من وجود قاعدة البيانات
c:\xampp\mysql\bin\mysql -u root -e "SHOW DATABASES;"

# أنشئها إذا لم تكن موجودة
c:\xampp\mysql\bin\mysql -u root -e "CREATE DATABASE certificates_db CHARACTER SET utf8mb4;"

# ثم أعد الترحيلات
php artisan migrate --seed
```

### 2. خطأ: "Class not found"
```bash
# حدّث الـ autoloader
composer dump-autoload
```

### 3. خطأ: "Permission denied" (مشاكل الملفات)
```bash
# تأكد من إمكانية الكتابة في:
# - storage/
# - bootstrap/cache/
```

### 4. الصفحات البيضاء (Blank Page)
```bash
# تحقق من ملف السجلات
cat storage/logs/laravel.log

# أو قم بمسح الـ cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## الخطوات التالية

1. ادخل بـ admin@test.com / password123
2. استعرض الموظفين الموجودين
3. اختر موظف وعرّج على صفحة تفاصيله
4. اختر نوع شهادة وأنشئها
5. عاين واطبع أو حمّل PDF
6. استكشف الإعدادات وخصص البيانات

## الدعم الفني

إذا واجهت أي مشكلة:

1. تحقق من ملف `.env` وتأكد من بيانات قاعدة البيانات
2. افحص `storage/logs/laravel.log`
3. أعد تشغيل الخدمات (Apache و MySQL)
4. امسح الـ cache: `php artisan cache:clear`

---

**ملاحظة:** جميع البيانات الافتراضية محفوظة في قاعدة البيانات ويمكنك البدء فوراً!
