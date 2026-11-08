# فروشگاه مدرن — راهنمای اجرای پروژه

## پیش‌نیازها
- PHP 8.1 یا بالاتر
- Composer
- MySQL یا MariaDB روشن

## مراحل اجرا (به همین ترتیب)

1) وارد پوشه پروژه شوید:
```bash
cd path/to/modern-shop

composer install
cp .env.example .env


.env داخل
APP_URL=http://localhost:8000
APP_TIMEZONE=Asia/Tehran
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=modern_shop
DB_USERNAME=root
DB_PASSWORD=



ساخت دیتابیس خالی به نام modern_shop (در phpMyAdmin یا خط فرمان):
CREATE DATABASE modern_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

php artisan key:generate
php artisan migrate
اتصال پوشه تصاویر:
php artisan storage:link


ساخت حساب مدیر:
php artisan tinker
\App\Models\User::create(['name' => 'مدیر سیستم', 'email' => 'admin@shop.test', 'password' => bcrypt('password'), 'role' => 'admin']);
اگر خطای نقص فیلد داد، به‌جای آن دستور php artisan db:seed را اجرا کنید


ساخت حساب کاربر تستی:
php artisan tinker
\App\Models\User::create(['name' => 'کاربر تست', 'email' => 'user@shop.test', 'password' => bcrypt('password'), 'role' => 'user']);


php artisan serve




.............................................................

> توسعه‌دهنده: محمد جواد رییسی


   database:
   modern_shop

      php artisan migrate:fresh --seed
      php artisan serve


مدیر سیستم
ایمیل: admin@modernshop.com
رمز عبور: Admin@12345

کاربر عادی
ایمیل: user@modernshop.com
رمز عبور: User@12345