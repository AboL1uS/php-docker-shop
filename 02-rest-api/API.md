# Запросы к API — команды для Git Bash

Контейнеры должны быть запущены (`docker compose up -d` в папке `02-rest-api`).
Вставка в Git Bash: **Shift+Insert** или правая кнопка мыши → Paste.

`-w "\nHTTP %{http_code}\n"` — в конце ответа печатается HTTP-код.
Запросы с телом отправляются через `printf ... | curl --data-binary @-`: если писать `curl -d '...'`, Git Bash испортит кириллицу.

> Где написано `ID` — подставьте id из ответа на POST (например, `"id": 8` → `?id=8`).

---

## 1. Клиенты (`/api/customers.php`)

### GET — все клиенты (200)
```bash
curl -s -w "\nHTTP %{http_code}\n" http://localhost:8080/api/customers.php
```

### GET — один клиент по id (200)
```bash
curl -s -w "\nHTTP %{http_code}\n" "http://localhost:8080/api/customers.php?id=1"
```

### POST — создать клиента (201)
```bash
printf '%s' '{"name": "Сергей Сергеев", "email": "sergeev@example.com"}' | curl -s -w "\nHTTP %{http_code}\n" -X POST http://localhost:8080/api/customers.php -H "Content-Type: application/json" --data-binary @-
```

### PUT — изменить клиента (200)
```bash
printf '%s' '{"name": "Сергей Новиков", "email": "sergeev@example.com"}' | curl -s -w "\nHTTP %{http_code}\n" -X PUT "http://localhost:8080/api/customers.php?id=ID" -H "Content-Type: application/json" --data-binary @-
```

### DELETE — удалить клиента вместе с его заказами (200)
```bash
curl -s -w "\nHTTP %{http_code}\n" -X DELETE "http://localhost:8080/api/customers.php?id=ID"
```

---

## 2. Заказы (`/api/orders.php`)

### GET — все заказы (200)
```bash
curl -s -w "\nHTTP %{http_code}\n" http://localhost:8080/api/orders.php
```

### GET — один заказ по id (200)
```bash
curl -s -w "\nHTTP %{http_code}\n" "http://localhost:8080/api/orders.php?id=3"
```

### GET — все заказы одного клиента, связь сущностей (200)
```bash
curl -s -w "\nHTTP %{http_code}\n" "http://localhost:8080/api/orders.php?customer_id=1"
```

### POST — создать заказ (201)
```bash
printf '%s' '{"customer_id": 1, "product": "Планшет", "amount": 30000}' | curl -s -w "\nHTTP %{http_code}\n" -X POST http://localhost:8080/api/orders.php -H "Content-Type: application/json" --data-binary @-
```

### PUT — изменить заказ (200)
```bash
printf '%s' '{"customer_id": 1, "product": "Планшет с чехлом", "amount": 32500.50}' | curl -s -w "\nHTTP %{http_code}\n" -X PUT "http://localhost:8080/api/orders.php?id=ID" -H "Content-Type: application/json" --data-binary @-
```

### DELETE — удалить заказ (200)
```bash
curl -s -w "\nHTTP %{http_code}\n" -X DELETE "http://localhost:8080/api/orders.php?id=ID"
```

---

## 3. Ошибки — клиенты

### 404 — клиента не существует
```bash
curl -s -w "\nHTTP %{http_code}\n" "http://localhost:8080/api/customers.php?id=999"
```

### 400 — id не число
```bash
curl -s -w "\nHTTP %{http_code}\n" "http://localhost:8080/api/customers.php?id=abc"
```

### 422 — некорректный email
```bash
printf '%s' '{"name": "Тест", "email": "не-email"}' | curl -s -w "\nHTTP %{http_code}\n" -X POST http://localhost:8080/api/customers.php -H "Content-Type: application/json" --data-binary @-
```

### 422 — нет имени
```bash
printf '%s' '{"email": "noname@example.com"}' | curl -s -w "\nHTTP %{http_code}\n" -X POST http://localhost:8080/api/customers.php -H "Content-Type: application/json" --data-binary @-
```

### 409 — email уже занят
```bash
printf '%s' '{"name": "Дубль", "email": "ivanov@example.com"}' | curl -s -w "\nHTTP %{http_code}\n" -X POST http://localhost:8080/api/customers.php -H "Content-Type: application/json" --data-binary @-
```

### 400 — тело не JSON
```bash
printf '%s' 'просто текст' | curl -s -w "\nHTTP %{http_code}\n" -X POST http://localhost:8080/api/customers.php -H "Content-Type: application/json" --data-binary @-
```

### 400 — PUT без id
```bash
printf '%s' '{"name": "X", "email": "x@example.com"}' | curl -s -w "\nHTTP %{http_code}\n" -X PUT http://localhost:8080/api/customers.php -H "Content-Type: application/json" --data-binary @-
```

### 404 — PUT несуществующего клиента
```bash
printf '%s' '{"name": "X", "email": "x@example.com"}' | curl -s -w "\nHTTP %{http_code}\n" -X PUT "http://localhost:8080/api/customers.php?id=999" -H "Content-Type: application/json" --data-binary @-
```

### 400 — DELETE без id
```bash
curl -s -w "\nHTTP %{http_code}\n" -X DELETE http://localhost:8080/api/customers.php
```

### 405 — метод не поддерживается
```bash
curl -s -w "\nHTTP %{http_code}\n" -X PATCH "http://localhost:8080/api/customers.php?id=1"
```

---

## 4. Ошибки — заказы

### 404 — заказа не существует
```bash
curl -s -w "\nHTTP %{http_code}\n" "http://localhost:8080/api/orders.php?id=999"
```

### 400 — customer_id не число
```bash
curl -s -w "\nHTTP %{http_code}\n" "http://localhost:8080/api/orders.php?customer_id=abc"
```

### 422 — клиента не существует (внешний ключ)
```bash
printf '%s' '{"customer_id": 999, "product": "Флешка", "amount": 800}' | curl -s -w "\nHTTP %{http_code}\n" -X POST http://localhost:8080/api/orders.php -H "Content-Type: application/json" --data-binary @-
```

### 422 — отрицательная сумма
```bash
printf '%s' '{"customer_id": 1, "product": "Флешка", "amount": -5}' | curl -s -w "\nHTTP %{http_code}\n" -X POST http://localhost:8080/api/orders.php -H "Content-Type: application/json" --data-binary @-
```

### 422 — нет товара
```bash
printf '%s' '{"customer_id": 1, "amount": 800}' | curl -s -w "\nHTTP %{http_code}\n" -X POST http://localhost:8080/api/orders.php -H "Content-Type: application/json" --data-binary @-
```

### 404 — DELETE несуществующего заказа
```bash
curl -s -w "\nHTTP %{http_code}\n" -X DELETE "http://localhost:8080/api/orders.php?id=999"
```

---

## 5. Сценарий для показа на защите (по порядку)

1. POST — создать клиента → запомнить его `id`.
2. POST — создать заказ с `"customer_id": <этот id>` → запомнить `id` заказа.
3. GET `orders.php?customer_id=<id клиента>` — заказ виден у клиента.
4. PUT — изменить заказ.
5. DELETE — удалить клиента → его заказы удалятся каскадно.
6. GET `orders.php?customer_id=<id клиента>` → пустой список `[]`.

Все проверки сразу одной командой: `bash test_api.sh`.
