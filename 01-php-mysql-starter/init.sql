CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    surname VARCHAR(50) NOT NULL
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (name, surname) VALUES
('Ivan', 'Ivanov'),
('Petr', 'Petrov'),
('Anna', 'Smirnova'),
('Sergey', 'Sergeev');