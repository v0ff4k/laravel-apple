### Соблюдение:
+    MVC и Eloquent ORM  
+    ООП-логики яблока (падение, гниение через 5 часов, поедание, самоудаление)  
+    HTTP Basic Auth для всего /admin  
+    Bootstrap 5.3.8 + jQuery 3.7.1  
+    Миграции, фабрики, контроллеры  
+    Unit и Feature тесты  
+    Чистая архитектура без избыточности

### 📁 Структура проекта (Laravel-стандарт)
```
laravel-apple/
   ├── app/
   │   ├── Models/Apple.php
   │   └── Http/Controllers/Admin/AppleController.php
   ├── database/
   │   ├── migrations/2026_01_06_180652_create_apples_table.php
   │   └── factories/AppleFactory.php
   ├── routes/
   │   └── web.php
   ├── resources/views/admin/apple/index.blade.php
   ├── public/
   │   ├── css/app.css (Bootstrap)
   │   └── js/app.js (jQuery + Bootstrap)
   ├── tests/
   │   ├── Unit/AppleTest.php
   │   └── Feature/AppleControllerTest.php
   └── .env
```

### INSTALL
1. cli: `php artisan migrate`
2. cli: `php artisan serve` 
3. browser: `http://127.0.0.1:8000/admin/apple` with simple cred-s:  _admin_ **admin123**
<hr >

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is...blabla...

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is bla, bla, and blabla...

## Learning Laravel

Laravel has blablabla

You may also try blablabla.

If you don't feel blablabla

## Laravel Sponsors

We would like to blablablabla

### Premium Partners

- **Vehikl**
- **Tighten Co.**
- **WebReinvent**
- **Kirschbaum Development Group**
- **64 Robots**
- **Curotec**
- **Cyber-Duck**
- **DevSquad**
- **Jump24**
- **Redberry**
- **Active Logic**
- **byte5**
- **OP.GG**

## Contributing

Thank you for blabla.

## Code of Conduct

In order to blabla.

## Security Vulnerabilities

If you discover blabla

## License

The Laravel framework is blablabla.
