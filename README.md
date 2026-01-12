API для управления задачами
Простое REST API для управления списком задач на Laravel.

Установка
bash
# Клонировать проект
git clone [git@github.com:CoolPaK/todo-api.git]
cd todo-api

# Установить зависимости
composer install

# Настроить базу данных
touch database/database.sqlite

# Настроить окружение
cp .env.example .env
php artisan key:generate

# Создать таблицы
php artisan migrate

# (Опционально) Заполнить тестовыми данными
php artisan db:seed

# Запустить сервер
php artisan serve
Использование
API доступно по адресу: http://localhost:8000/api

Эндпоинты
Метод	URL	Описание
GET	/api/tasks	Получить все задачи
POST	/api/tasks	Создать задачу
GET	/api/tasks/{id}	Получить задачу по ID
PUT	/api/tasks/{id}	Обновить задачу
DELETE	/api/tasks/{id}	Удалить задачу
Пример запроса
Создание задачи:

bash
curl -X POST http://localhost:8000/api/tasks \
  -H "Content-Type: application/json" \
  -d '{"title": "Новая задача", "status": "pending"}'
Поля задачи
title (обязательно) - название задачи

description (необязательно) - описание

status (необязательно) - статус: pending, in_progress, completed

Технические детали
Фреймворк: Laravel 10+

База данных: SQLite

Тестирование: cURL или Postman