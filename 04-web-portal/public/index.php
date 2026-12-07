<?php
// Главная страница: приветствие, текущие настройки (cookie) и сведения о сессии.
require_once __DIR__ . '/../src/app.php';

$login = getLoginCookie();
$theme = getTheme();
$lang = getLang();

renderHeader('title_home');
?>
    <div class="card">
        <h1>
            <?php if ($login !== null): ?>
                <?= e(t('hello_user')) ?>, <?= e($login) ?>!
            <?php else: ?>
                <?= e(t('hello_guest')) ?>
            <?php endif; ?>
        </h1>

        <h2><?= e(t('prefs_title')) ?></h2>
        <table>
            <tr><th><?= e(t('pref_theme')) ?></th><td><?= e(t('theme_' . $theme)) ?></td></tr>
            <tr>
                <th><?= e(t('pref_lang')) ?></th>
                <td><?= e(t('lang_' . $lang)) ?> — <?= e(t('lang_src_' . langSource())) ?></td>
            </tr>
            <tr>
                <th><?= e(t('pref_login')) ?></th>
                <td><?= $login !== null ? e($login) : e(t('pref_none')) ?></td>
            </tr>
        </table>

        <form method="post" action="/settings.php">
            <label>
                <?= e(t('pref_theme')) ?>
                <select name="theme">
                    <?php foreach (THEMES as $item): ?>
                        <option value="<?= e($item) ?>" <?= $item === $theme ? 'selected' : '' ?>><?= e(t('theme_' . $item)) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                <?= e(t('pref_lang')) ?>
                <select name="lang">
                    <?php foreach (LANGS as $item): ?>
                        <option value="<?= e($item) ?>" <?= $item === $lang ? 'selected' : '' ?>><?= e(t('lang_' . $item)) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="submit"><?= e(t('save')) ?></button>
        </form>

        <h2><?= e(t('session_title')) ?></h2>
        <table>
            <tr><th><?= e(t('session_visits')) ?></th><td><?= (int)$_SESSION['visits'] ?></td></tr>
            <tr><th><?= e(t('session_id')) ?></th><td><?= e(substr(session_id(), 0, 8)) ?></td></tr>
        </table>
        <p><?= e(t('session_note')) ?></p>
    </div>
<?php
renderFooter();
