<?php
// Хранение сессий в таблице sessions MySQL вместо файлов на диске.
// PHP сам вызывает эти методы: при session_start() — open и read, при завершении скрипта — write и close.
class DbSessionHandler implements SessionHandlerInterface
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    // Соединение с БД уже открыто снаружи, поэтому open и close ничего не делают
    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    // Прочитать данные сессии. Если сессии нет — пустая строка (PHP начнёт новую)
    public function read(string $id): string|false
    {
        $stmt = $this->db->prepare('SELECT data FROM sessions WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->get_result()->fetch_assoc();
        return $row === null ? '' : $row['data'];
    }

    // Сохранить данные: если строки с таким id нет — вставим, если есть — обновим данные и время
    public function write(string $id, string $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO sessions (id, data, last_access) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE data = VALUES(data), last_access = VALUES(last_access)'
        );
        $stmt->execute([$id, $data, time()]);
        return true;
    }

    // Удалить сессию (при выходе или session_destroy)
    public function destroy(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM sessions WHERE id = ?');
        $stmt->execute([$id]);
        return true;
    }

    // Сборка мусора: удаляем сессии, к которым не обращались дольше $max_lifetime секунд
    public function gc(int $max_lifetime): int|false
    {
        $stmt = $this->db->prepare('DELETE FROM sessions WHERE last_access < ?');
        $stmt->execute([time() - $max_lifetime]);
        return $stmt->affected_rows;
    }
}
