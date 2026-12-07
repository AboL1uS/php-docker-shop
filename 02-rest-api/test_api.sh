#!/usr/bin/env bash
# Ручное тестирование REST API через curl.
# Запуск (контейнеры должны быть запущены): bash test_api.sh

BASE="http://localhost:8080/api"

# Запрос без тела (GET, DELETE): напечатать тело ответа и HTTP-код
run() {
    echo
    echo "=== $1"
    curl -s -w '\nHTTP %{http_code}\n' -X "$2" "$3"
}

# Запрос с JSON-телом (POST, PUT). Тело передаём через stdin (--data-binary @-):
# в Git Bash на Windows кириллица в аргументах командной строки перекодируется в CP1251 и ломает JSON.
send() {
    echo
    echo "=== $1"
    printf '%s' "$4" | curl -s -w '\nHTTP %{http_code}\n' -X "$2" "$3" \
        -H "Content-Type: application/json" --data-binary @-
}

# Достать "id" из JSON-ответа (без jq)
extract_id() {
    sed -n 's/.*"id": \([0-9]*\).*/\1/p' | head -1
}

# Уникальный email, чтобы скрипт можно было запускать повторно
EMAIL="test$(date +%s)@example.com"

echo "########## КЛИЕНТЫ ##########"
run "GET все клиенты"                 GET "$BASE/customers.php"
run "GET клиент id=1"                 GET "$BASE/customers.php?id=1"
run "GET несуществующий клиент (404)" GET "$BASE/customers.php?id=999"
run "GET некорректный id (400)"       GET "$BASE/customers.php?id=abc"

CREATED=$(send "POST создать клиента (201)" POST "$BASE/customers.php" \
    "{\"name\": \"Мария Кузнецова\", \"email\": \"$EMAIL\"}")
echo "$CREATED"
CUSTOMER_ID=$(echo "$CREATED" | extract_id)

send "POST некорректный email (422)"  POST "$BASE/customers.php" '{"name": "Тест", "email": "не-email"}'
send "POST без имени (422)"           POST "$BASE/customers.php" '{"email": "noname@example.com"}'
send "POST повторный email (409)"     POST "$BASE/customers.php" "{\"name\": \"Дубль\", \"email\": \"$EMAIL\"}"
send "POST тело не JSON (400)"        POST "$BASE/customers.php" 'просто текст'
send "PUT обновить клиента $CUSTOMER_ID" PUT "$BASE/customers.php?id=$CUSTOMER_ID" \
    "{\"name\": \"Мария Кузнецова-Иванова\", \"email\": \"$EMAIL\"}"
send "PUT без id (400)"               PUT "$BASE/customers.php" '{"name": "X", "email": "x@example.com"}'
send "PUT несуществующий клиент (404)" PUT "$BASE/customers.php?id=999" '{"name": "X", "email": "x@example.com"}'

echo
echo "########## ЗАКАЗЫ ##########"
run "GET все заказы"                  GET "$BASE/orders.php"
run "GET заказ id=3"                  GET "$BASE/orders.php?id=3"
run "GET заказы клиента 1"            GET "$BASE/orders.php?customer_id=1"

CREATED=$(send "POST создать заказ для клиента $CUSTOMER_ID (201)" POST "$BASE/orders.php" \
    "{\"customer_id\": $CUSTOMER_ID, \"product\": \"Планшет\", \"amount\": 30000}")
echo "$CREATED"
ORDER_ID=$(echo "$CREATED" | extract_id)

send "POST заказ несуществующему клиенту (422)" POST "$BASE/orders.php" '{"customer_id": 999, "product": "Флешка", "amount": 800}'
send "POST отрицательная сумма (422)" POST "$BASE/orders.php" '{"customer_id": 1, "product": "Флешка", "amount": -5}'
send "PUT обновить заказ $ORDER_ID"   PUT "$BASE/orders.php?id=$ORDER_ID" \
    "{\"customer_id\": $CUSTOMER_ID, \"product\": \"Планшет с чехлом\", \"amount\": 32500.50}"
run "DELETE заказ $ORDER_ID"          DELETE "$BASE/orders.php?id=$ORDER_ID"
run "GET удалённый заказ (404)"       GET "$BASE/orders.php?id=$ORDER_ID"

echo
echo "########## СВЯЗЬ И ПРОЧЕЕ ##########"
send "POST ещё заказ клиенту $CUSTOMER_ID" POST "$BASE/orders.php" \
    "{\"customer_id\": $CUSTOMER_ID, \"product\": \"Чехол\", \"amount\": 1200}"
run "DELETE клиент $CUSTOMER_ID (каскадно удалит его заказы)" DELETE "$BASE/customers.php?id=$CUSTOMER_ID"
run "GET заказы удалённого клиента (пустой список)" GET "$BASE/orders.php?customer_id=$CUSTOMER_ID"
run "PATCH не поддерживается (405)"   PATCH "$BASE/customers.php?id=1"
