<?php
// Общая «рамка» страниц: шапка с меню и подвал.

// Вывести начало страницы. $titleKey — ключ перевода для заголовка вкладки
function renderHeader(string $titleKey): void
{
    ?>
<!DOCTYPE html>
<html lang="<?= e(getLang()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(t($titleKey)) ?> — Маркетплейс</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="theme-<?= e(getTheme()) ?>">
    <nav>
        <div class="menu">
            <a href="/index.php"><?= e(t('menu_home')) ?></a>
            <a href="/files.php"><?= e(t('menu_files')) ?></a>
            <a href="/delivery.html"><?= e(t('menu_delivery')) ?></a>
            <a href="/contacts.html"><?= e(t('menu_contacts')) ?></a>
            <a href="/api/customers.php"><?= e(t('menu_customers')) ?></a>
            <a href="/api/orders.php"><?= e(t('menu_orders')) ?></a>
        </div>
        <div class="user">
            <?php if (currentUserId() !== null): ?>
                <span><?= e(t('logged_as')) ?> <b><?= e((string)$_SESSION['login']) ?></b></span>
                <form method="post" action="/logout.php" class="inline">
                    <button type="submit"><?= e(t('menu_logout')) ?></button>
                </form>
            <?php else: ?>
                <a href="/login.php"><?= e(t('menu_login')) ?></a>
            <?php endif; ?>
        </div>
    </nav>
<?php
}

// Вывести конец страницы
function renderFooter(): void
{
    ?>
</body>
</html>
<?php
}
