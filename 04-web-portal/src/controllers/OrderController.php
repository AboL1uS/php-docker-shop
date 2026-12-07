<?php
// Контроллер заказов: принимает данные запроса, работает с таблицей orders
// и формирует JSON-ответ. Каждый публичный метод соответствует одной операции API.
class OrderController
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    // GET /api/orders.php — все заказы
    // GET /api/orders.php?customer_id=1 — заказы одного клиента (использует связь сущностей)
    public function index(?int $customerId): void
    {
        if ($customerId === null) {
            $result = $this->db->query('SELECT * FROM orders ORDER BY id');
        } else {
            $stmt = $this->db->prepare('SELECT * FROM orders WHERE customer_id = ? ORDER BY id');
            $stmt->execute([$customerId]);
            $result = $stmt->get_result();
        }

        $orders = [];
        while ($row = $result->fetch_assoc()) {
            $orders[] = Order::fromRow($row);
        }
        sendJson($orders);
    }

    // GET /api/orders.php?id=3 — один заказ
    public function show(int $id): void
    {
        sendJson($this->findOrFail($id));
    }

    // POST /api/orders.php — создать заказ
    public function store(array $data): void
    {
        $order = $this->validate($data);
        $stmt = $this->db->prepare('INSERT INTO orders (customer_id, product, amount) VALUES (?, ?, ?)');
        $this->executeWithCustomerCheck($stmt, [$order->getCustomerId(), $order->getProduct(), $order->getAmount()]);
        sendJson($this->find($this->db->insert_id), 201);
    }

    // PUT /api/orders.php?id=3 — полностью заменить данные заказа
    public function update(int $id, array $data): void
    {
        $this->findOrFail($id);
        $order = $this->validate($data);
        $stmt = $this->db->prepare('UPDATE orders SET customer_id = ?, product = ?, amount = ? WHERE id = ?');
        $this->executeWithCustomerCheck($stmt, [$order->getCustomerId(), $order->getProduct(), $order->getAmount(), $id]);
        sendJson($this->find($id));
    }

    // DELETE /api/orders.php?id=3 — удалить заказ
    public function destroy(int $id): void
    {
        $this->findOrFail($id);
        $stmt = $this->db->prepare('DELETE FROM orders WHERE id = ?');
        $stmt->execute([$id]);
        sendJson(['message' => "Заказ $id удалён"]);
    }

    private function find(int $id): ?Order
    {
        $stmt = $this->db->prepare('SELECT * FROM orders WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->get_result()->fetch_assoc();
        return $row ? Order::fromRow($row) : null;
    }

    private function findOrFail(int $id): Order
    {
        $order = $this->find($id);
        if ($order === null) {
            sendError("Заказ с id=$id не найден", 404);
        }
        return $order;
    }

    // Проверить поля из тела запроса. При ошибке — 422 Unprocessable Entity.
    private function validate(array $data): Order
    {
        $customerId = filter_var($data['customer_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $product = is_string($data['product'] ?? null) ? trim($data['product']) : '';
        $amount = filter_var($data['amount'] ?? null, FILTER_VALIDATE_FLOAT);

        if ($customerId === false) {
            sendError("Поле 'customer_id' обязательно и должно быть положительным целым числом", 422);
        }
        if ($product === '') {
            sendError("Поле 'product' обязательно и должно быть непустой строкой", 422);
        }
        if ($amount === false || $amount < 0) {
            sendError("Поле 'amount' обязательно и должно быть неотрицательным числом", 422);
        }
        return new Order($customerId, $product, $amount);
    }

    // Выполнить INSERT/UPDATE; если клиента с таким id нет (нарушен внешний ключ, код MySQL 1452) — 422
    private function executeWithCustomerCheck(mysqli_stmt $stmt, array $params): void
    {
        try {
            $stmt->execute($params);
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1452) {
                sendError("Клиент с id={$params[0]} не существует", 422);
            }
            throw $e;
        }
    }
}
