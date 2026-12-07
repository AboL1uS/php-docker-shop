<?php
// Страница входа: GET — форма, POST — проверка логина и пароля.
require_once __DIR__ . '/../src/app.php';

// Уже вошедшему форма не нужна
if (currentUserId() !== null) {
    header('Location: /files.php');
    exit;
}

$error = false;
$loginValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginValue = isset($_POST['login']) ? (string)$_POST['login'] : '';
    $password = isset($_POST['password']) ? (string)$_POST['password'] : '';

    if (login($db, $loginValue, $password)) {
        header('Location: /files.php');
        exit;
    }
    // Неверные данные: показываем форму снова с ошибкой (редирект не нужен — состояние не менялось)
    $error = true;
}

renderHeader('title_login');
?>
    <div class="card">
        <h1><?= e(t('login_title')) ?></h1>
        <?php if ($error): ?>
            <div class="msg-error"><b><?= e(t('flash_error')) ?>:</b> <?= e(t('login_error')) ?></div>
        <?php endif; ?>
        <form method="post" action="/login.php">
            <label>
                <?= e(t('login_login')) ?>
                <input type="text" name="login" value="<?= e($loginValue) ?>" maxlength="50" required>
            </label>
            <label>
                <?= e(t('login_password')) ?>
                <input type="password" name="password" required>
            </label>
            <button type="submit"><?= e(t('login_button')) ?></button>
        </form>
    </div>
<?php
renderFooter();
