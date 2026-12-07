SET NAMES utf8mb4;

-- Сущность 1: клиент
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Сущность 2: заказ. Связь «один клиент — много заказов» через внешний ключ customer_id.
-- ON DELETE CASCADE: при удалении клиента удаляются и его заказы.
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    product VARCHAR(100) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO customers (name, email) VALUES
('Иван Иванов', 'ivanov@example.com'),
('Пётр Петров', 'petrov@example.com'),
('Анна Смирнова', 'smirnova@example.com');

INSERT INTO orders (customer_id, product, amount) VALUES
(1, 'Ноутбук', 75000.00),
(1, 'Мышь', 1500.00),
(2, 'Монитор', 22000.00),
(3, 'Клавиатура', 3500.00),
(3, 'Наушники', 5000.00);
