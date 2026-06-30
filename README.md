# Short Link Service

Сервис сокращения ссылок (тестовое задание).  
Реализован на Laravel 10+ с использованием Filament v3 для личного кабинета.

## Функциональность
- Регистрация и аутентификация пользователей
- Создание коротких ссылок (указывается оригинальный URL)
- Редирект по короткой ссылке с сохранением статистики
- Личный кабинет: список своих ссылок, удаление, просмотр переходов
- По каждой ссылке отображается: количество кликов, IP-адреса и даты переходов

## Требования
- PHP 8.1+
- Composer
- SQLite (или MySQL/PostgreSQL при желании)

## Установка и запуск

1. Клонируйте репозиторий:
   ```bash
   git clone git@github.com:EvgenijDev/short-link.git
   cd short-link

2. Скопируйте .env.example в .env:

   ```bash
   cp .env.example .env
   ```

   В файле `.env` пропишите:
   DB_CONNECTION=sqlite
   DB_DATABASE=database/database.sqlite  

3. Создайте файл базы данных SQLite:

   ```bash
   touch database/database.sqlite



4. Установите зависимости:

   ```bash
   composer install

5. Сгенерируйте ключ приложения:

   ```bash
   php artisan key:generate

6. Выполните миграции:

   ```bash
   php artisan migrate

7. Запустите локальный сервер:

   ```bash
   php artisan serve

8. Откройте в браузере http://localhost:8000/dashboard и зарегистрируйте пользователя.

# Используемые технологии
   Laravel 10

   FilamentPHP v3

   SQLite