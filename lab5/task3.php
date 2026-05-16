<?php
if (isset($_GET['set_lang'])) {
    $allowed = ['uz', 'ru', 'en'];
    $lang = in_array($_GET['set_lang'], $allowed) ? $_GET['set_lang'] : 'uz';
    setcookie('lang', $lang, time() + 30 * 86400, '/', '', false, true);
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

if (isset($_GET['clear_lang'])) {
    setcookie('lang', '', time() - 3600, '/');
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

$lang = $_COOKIE['lang'] ?? 'uz';

$greetings = [
    'uz' => 'Assalomu alaykum!',
    'ru' => 'Добро пожаловать!',
    'en' => 'Welcome!',
];

$lang_names = [
    'uz' => 'O\'zbek',
    'ru' => 'Русский',
    'en' => 'English',
];

$greeting = $greetings[$lang] ?? $greetings['uz'];
$lang_name = $lang_names[$lang] ?? $lang_names['uz'];
$expire_info = '30 kun';
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Topshiriq 3 – Cookie Til Tanlovi</title>
    <style>
        body { font-family: Arial; max-width: 550px; margin: 60px auto; padding: 0 16px; text-align: center; }
        h2 { color: #1F5C99; }
        .greeting { font-size: 28px; font-weight: bold; color: #1F5C99; margin: 24px 0; padding: 20px; background: #e3f2fd; border-radius: 10px; }
        .lang-btns { display: flex; gap: 12px; justify-content: center; margin-bottom: 24px; }
        .lang-btn { padding: 10px 22px; border: 2px solid #1F5C99; border-radius: 6px; background: #fff; color: #1F5C99; font-size: 15px; cursor: pointer; text-decoration: none; font-weight: bold; }
        .lang-btn.active { background: #1F5C99; color: #fff; }
        .info-box { background: #f5f8ff; border-radius: 8px; padding: 16px; margin-bottom: 16px; text-align: left; }
        .info-box p { margin: 6px 0; }
        .clear-btn { padding: 9px 20px; background: #c62828; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; text-decoration: none; }
    </style>
</head>
<body>
<h2>Cookie – Til Tanlovi</h2>

<div class="lang-btns">
    <a href="?set_lang=uz" class="lang-btn <?= $lang === 'uz' ? 'active' : '' ?>">O'zbek</a>
    <a href="?set_lang=ru" class="lang-btn <?= $lang === 'ru' ? 'active' : '' ?>">Русский</a>
    <a href="?set_lang=en" class="lang-btn <?= $lang === 'en' ? 'active' : '' ?>">English</a>
</div>

<div class="greeting"><?= htmlspecialchars($greeting) ?></div>

<div class="info-box">
    <p><b>Saqlangan til:</b> <?= htmlspecialchars($lang_name) ?> (<?= htmlspecialchars($lang) ?>)</p>
    <p><b>Cookie muddati:</b> <?= $expire_info ?></p>
    <p><b>Cookie nomi:</b> lang</p>
</div>

<a href="?clear_lang=1" class="clear-btn">Cookie o'chirish</a>
</body>
</html>
