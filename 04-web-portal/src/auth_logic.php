<?php
// Вход и выход пользователя. Состояние входа хранится в сессии ($_SESSION).

// Проверить логин и пароль. При успехе — запомнить пользователя в сессии
function login(mysqli $db, string $login, string $password): bool
{
    $stmt = $db->prepare('SELECT id, password_hash FROM users WHERE login = ?');
    $stmt->execute([$login]);
    $user = $stmt->get_result()->fetch_assoc();

    // password_verify сравнивает пароль с хэшем; в БД сам пароль не хранится
    if ($user === null || !password_verify($password, $user['password_hash'])) {
        return false;
    }

    // Новый id сессии после входа защищает от фиксации сессии (session fixation)
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['login'] = $login;
    // Логин запоминаем в cookie, чтобы приветствовать пользователя и после выхода
    setPrefCookie('login', $login);
    return true;
}

// Выйти: очистить данные сессии, удалить cookie сессии и саму сессию в БД
function logout(): void
{
    $_SESSION = [];
    setcookie(session_name(), '', time() - 3600, '/');
    session_destroy();
}

// id вошедшего пользователя или null, если не входил
function currentUserId(): ?int
{
    return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
}

// Закрыть страницу для неавторизованных: перенаправить на форму входа
function requireLogin(): void
{
    if (currentUserId() === null) {
        header('Location: /login.php');
        exit;
    }
}
