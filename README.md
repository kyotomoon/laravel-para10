# Пара 10. Установка Laravel и структура проекта

Проект создан командой:

```
composer create-project laravel/laravel my-app
```

Запуск:

```
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Страница открывается по адресу http://127.0.0.1:8000

## Где что лежит

| Что | Где |
|---|---|
| Маршруты | `routes/web.php` |
| Контроллеры | `app/Http/Controllers/` |
| Представления | `resources/views/` |

Приветственная страница изменена в `resources/views/welcome.blade.php`.

Отчёт со скриншотами: `REPORT.docx`.
