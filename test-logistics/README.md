# CRM (тестовое задание)

## Установка и запуск (локально)
1. Создайте БД (пример: `crm_test`).
2. Импортируйте схему:

```sql
-- schema.sql
```

## Создаем .env

```bash
  cp .env.example .env
```

3. Настройте подключение к БД в файле `.env`:

```
MYSQL_DATABASE=crm_test
MYSQL_USER=crm
MYSQL_PASSWORD=crm
MYSQL_ROOT_PASSWORD=root
```

## Запуск через Docker Compose

1. Поднимите контейнеры:

```bash
docker compose up --build
```

2. Откройте приложение:
- http://localhost:8080

## Cron / обновление статусов встреч

Скрипт на автообновление статусов встреч

```bash
php bin/update_meetings_statuses.php
```

Настройка crontab, если поднимаем локально:
```cron
* * * * * /usr/bin/php /path/to/project/bin/update_meetings_statuses.php
```