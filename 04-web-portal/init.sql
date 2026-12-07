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

-- ===== Веб-портал =====

-- Хранилище сессий PHP: вместо файлов в /tmp данные $_SESSION лежат здесь.
-- id — идентификатор сессии (значение cookie PHPSESSID), data — сериализованный массив $_SESSION,
-- last_access — время последнего обращения (Unix-время), по нему сборщик мусора удаляет старые сессии.
CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR(128) NOT NULL PRIMARY KEY,
    data MEDIUMBLOB NOT NULL,
    last_access INT UNSIGNED NOT NULL,
    INDEX (last_access)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Пользователи сайта. Пароль хранится только в виде хэша (password_hash), а не открытым текстом.
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Загруженные PDF: сам файл лежит на диске в /var/www/uploads,
-- здесь только сведения о нём. stored_name — случайное имя файла на диске,
-- original_name — имя, под которым пользователь его загрузил (отдаём при скачивании).
CREATE TABLE IF NOT EXISTS files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    stored_name VARCHAR(64) NOT NULL UNIQUE,
    size INT UNSIGNED NOT NULL,
    uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Тестовые пользователи: ivan / ivan123, anna / anna123 (хэши получены через password_hash)
INSERT INTO users (login, password_hash) VALUES
('ivan', '$2y$12$GpTBsAX69u9HfwnXAjzPcey7C03QHZO0jmnopFjFNVXv8rERM398O'),
('anna', '$2y$12$9HWy32hhqb2txxb.BmhVR.BQMYswGeeAPrgLXelGR4YuARUsuheBW');
