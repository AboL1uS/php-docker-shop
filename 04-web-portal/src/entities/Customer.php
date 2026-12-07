<?php
// Сущность «Клиент». Поля повторяют столбцы таблицы customers.
// Сущность хранит только данные и ничего не знает о БД и HTTP — этим занимается контроллер.
class Customer implements JsonSerializable
{
    private ?int $id = null; // null, пока клиент не сохранён в БД
    private string $name;
    private string $email;

    public function __construct(string $name, string $email)
    {
        $this->name = $name;
        $this->email = $email;
    }

    // Создать объект из строки результата SQL-запроса
    public static function fromRow(array $row): Customer
    {
        $customer = new Customer($row['name'], $row['email']);
        $customer->setId((int)$row['id']);
        return $customer;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    // json_encode() не видит приватные поля, поэтому сами говорим, что отдавать в JSON
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
        ];
    }
}
