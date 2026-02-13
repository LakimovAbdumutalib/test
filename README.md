# Bank Applications — Test Task

Тестовое задание на позицию Junior PHP / Laravel Developer.

## Описание
Простое веб-приложение на Laravel 10 для работы с заявками клиентов банка.

### Реализовано
- CRUD заявок
- Статусы: draft / submitted
- Валидация по бизнес-правилам
- Фильтрация по статусу, типу продукта и ИНН
- Редактирование только в статусе draft

## Установка и запуск

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
