<?php
// Контроллер клиентов: принимает данные запроса, работает с таблицей customers
// и формирует JSON-ответ. Каждый публичный метод соответствует одной операции API.
class CustomerController
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    // GET /api/customers.php — список всех клиентов
    public function index(): void
    {
        $result = $this->db->query('SELECT id, name, email FROM customers ORDER BY id');
        $customers = [];
        while ($row = $result->fetch_assoc()) {
            $customers[] = Customer::fromRow($row);
        }
        sendJson($customers);
    }

    // GET /api/customers.php?id=1 — один клиент
    public function show(int $id): void
    {
        sendJson($this->findOrFail($id));
    }

    // POST /api/customers.php — создать клиента
    public function store(array $data): void
    {
        $customer = $this->validate($data);
        $stmt = $this->db->prepare('INSERT INTO customers (name, email) VALUES (?, ?)');
        $this->executeWithEmailCheck($stmt, [$customer->getName(), $customer->getEmail()]);
        // 201 Created — ресурс создан
        sendJson($this->find($this->db->insert_id), 201);
    }

    // PUT /api/customers.php?id=1 — полностью заменить данные клиента
    public function update(int $id, array $data): void
    {
        $this->findOrFail($id);
        $customer = $this->validate($data);
        $stmt = $this->db->prepare('UPDATE customers SET name = ?, email = ? WHERE id = ?');
        $this->executeWithEmailCheck($stmt, [$customer->getName(), $customer->getEmail(), $id]);
        sendJson($this->find($id));
    }

    // DELETE /api/customers.php?id=1 — удалить клиента (его заказы удалятся каскадно)
    public function destroy(int $id): void
    {
        $this->findOrFail($id);
        $stmt = $this->db->prepare('DELETE FROM customers WHERE id = ?');
        $stmt->execute([$id]);
        sendJson(['message' => "Клиент $id удалён вместе с его заказами"]);
    }

    // Найти клиента по id или вернуть null
    private function find(int $id): ?Customer
    {
        $stmt = $this->db->prepare('SELECT id, name, email FROM customers WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->get_result()->fetch_assoc();
        return $row ? Customer::fromRow($row) : null;
    }

    // Найти клиента или сразу ответить 404 Not Found
    private function findOrFail(int $id): Customer
    {
        $customer = $this->find($id);
        if ($customer === null) {
            sendError("Клиент с id=$id не найден", 404);
        }
        return $customer;
    }

    // Проверить поля из тела запроса. При ошибке — 422 Unprocessable Entity.
    private function validate(array $data): Customer
    {
        $name = is_string($data['name'] ?? null) ? trim($data['name']) : '';
        $email = is_string($data['email'] ?? null) ? trim($data['email']) : '';

        if ($name === '') {
            sendError("Поле 'name' обязательно и должно быть непустой строкой", 422);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            sendError("Поле 'email' должно содержать корректный email", 422);
        }
        return new Customer($name, $email);
    }

    // Выполнить INSERT/UPDATE; если email уже занят (код MySQL 1062) — ответить 409 Conflict
    private function executeWithEmailCheck(mysqli_stmt $stmt, array $params): void
    {
        try {
            $stmt->execute($params);
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                sendError('Клиент с таким email уже существует', 409);
            }
            throw $e;
        }
    }
}
