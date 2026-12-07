<?php
// Персонализация через cookie: тема, язык и последний логин хранятся в браузере.

// Допустимые значения (белый список): всё остальное из cookie или формы игнорируется
const THEMES = ['light', 'dark', 'colorblind'];
const LANGS = ['ru', 'en'];

// Тема оформления: из cookie, если значение допустимо, иначе светлая
function getTheme(): string
{
    $theme = isset($_COOKIE['theme']) ? (string)$_COOKIE['theme'] : '';
    return in_array($theme, THEMES, true) ? $theme : 'light';
}

// Язык из заголовка Accept-Language, например "en-US,en;q=0.9,ru;q=0.8".
// Возвращает первый поддерживаемый язык с наибольшим весом q, или null.
function langFromAcceptLanguage(): ?string
{
    $header = isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) ? (string)$_SERVER['HTTP_ACCEPT_LANGUAGE'] : '';
    $candidates = [];
    foreach (explode(',', $header) as $position => $part) {
        // Часть выглядит как "en-US" или "en;q=0.9"
        $pieces = explode(';', trim($part));
        // Берём только основной код языка: "en-US" -> "en"
        $code = strtolower(substr(trim($pieces[0]), 0, 2));
        $weight = 1.0;
        if (isset($pieces[1]) && str_starts_with(trim($pieces[1]), 'q=')) {
            $weight = (float)substr(trim($pieces[1]), 2);
        }
        if (in_array($code, LANGS, true)) {
            $candidates[] = ['code' => $code, 'weight' => $weight, 'position' => $position];
        }
    }
    if ($candidates === []) {
        return null;
    }
    // Сортируем по весу (больше — лучше), при равенстве — по порядку в заголовке
    usort($candidates, function ($a, $b) {
        if ($a['weight'] !== $b['weight']) {
            return $b['weight'] <=> $a['weight'];
        }
        return $a['position'] <=> $b['position'];
    });
    return $candidates[0]['code'];
}

// Откуда взят язык: 'cookie' (выбран пользователем), 'header' (Accept-Language) или 'default'
function langSource(): string
{
    $lang = isset($_COOKIE['lang']) ? (string)$_COOKIE['lang'] : '';
    if (in_array($lang, LANGS, true)) {
        return 'cookie';
    }
    return langFromAcceptLanguage() !== null ? 'header' : 'default';
}

// Язык страницы. Если пользователь не выбирал язык, сервер сам подбирает его
// по заголовку Accept-Language — это серверное согласование контента.
function getLang(): string
{
    if (langSource() === 'cookie') {
        return (string)$_COOKIE['lang'];
    }
    return langFromAcceptLanguage() ?? 'ru';
}

// Логин из cookie. Только для показа приветствия: для доступа к данным он не используется,
// так как cookie может подделать любой пользователь.
function getLoginCookie(): ?string
{
    if (isset($_COOKIE['login']) && $_COOKIE['login'] !== '') {
        return (string)$_COOKIE['login'];
    }
    return null;
}

// Поставить cookie на 30 дней.
// httponly — JavaScript не видит cookie; samesite Lax — cookie не отправляется с чужих сайтов при POST.
function setPrefCookie(string $name, string $value): void
{
    setcookie($name, $value, [
        'expires' => time() + 30 * 24 * 60 * 60,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

// Сохранить настройки из формы, только если значения есть в белом списке
function savePrefs(array $post): void
{
    if (isset($post['theme']) && in_array($post['theme'], THEMES, true)) {
        setPrefCookie('theme', $post['theme']);
    }
    if (isset($post['lang']) && in_array($post['lang'], LANGS, true)) {
        setPrefCookie('lang', $post['lang']);
    }
}
