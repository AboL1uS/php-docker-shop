<?php
// Сущность «Заказ». Поля повторяют столбцы таблицы orders.
// customerId — ссылка на клиента (внешний ключ customer_id).
class Order implements JsonSerializable
{
    private ?int $id = null;
    private int $customerId;
    private string $product;
    private float $amount;
    private ?string $createdAt = null; // дату ставит сама БД при вставке

    public function __construct(int $customerId, string $product, float $amount)
    {
        $this->customerId = $customerId;
        $this->product = $product;
        $this->amount = $amount;
    }

    // Создать объект из строки результата SQL-запроса
    public static function fromRow(array $row): Order
    {
        $order = new Order((int)$row['customer_id'], $row['product'], (float)$row['amount']);
        $order->setId((int)$row['id']);
        $order->createdAt = $row['created_at'];
        return $order;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCustomerId(): int
    {
        return $this->customerId;
    }

    public function getProduct(): string
    {
        return $this->product;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'customer_id' => $this->customerId,
            'product' => $this->product,
            'amount' => $this->amount,
            'created_at' => $this->createdAt,
        ];
    }
}
