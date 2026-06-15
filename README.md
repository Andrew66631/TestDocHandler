## Запуск проекта

Собрать и запустить контейнеры:

```bash
docker compose up -d --build
```

## Установка зависимостей

```bash
docker compose exec app composer install
```

---

## Генерация ключа приложения

```bash
docker compose exec app php artisan key:generate
```

---

## Выполнение миграций

```bash
docker compose exec app php artisan migrate
```

---

## Запуск тестов

Все тесты:

```bash
docker compose exec app php artisan test
```

## Запрос

```sql
with upload_stats as (
    select
        dr.upload_id,
        count(*) as documents_count,
        sum(
            case
                when dr.is_valid = true
                then 1
                else 0
            end
        ) as valid_count,
        sum(
            case
                when dr.is_valid = false
                then 1
                else 0
            end
        ) as invalid_count,
        sum(dr.amount) as total_amount,
        avg(dr.amount) as average_amount
    from document_rows dr
    group by dr.upload_id
)

select
    u.id,
    u.file_name,
    u.status,
    u.processed_at,
    s.documents_count,
    s.valid_count,
    s.invalid_count,
    s.total_amount,
    round(s.average_amount, 2) as average_amount
from uploads u
join upload_stats s
    on s.upload_id = u.id
order by s.documents_count desc;
```