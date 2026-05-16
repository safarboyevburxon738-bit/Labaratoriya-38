<?php
$statuses = [
    200 => ['OK', 'So\'rov muvaffaqiyatli bajarildi'],
    201 => ['Created', 'Yangi resurs muvaffaqiyatli yaratildi'],
    204 => ['No Content', 'Muvaffaqiyat, lekin kontent yo\'q'],
    301 => ['Moved Permanently', 'Sahifa doimiy ravishda ko\'chirilgan'],
    302 => ['Found', 'Sahifa vaqtincha boshqa joyda'],
    304 => ['Not Modified', 'Keshdan foydalanish mumkin'],
    400 => ['Bad Request', 'Noto\'g\'ri so\'rov – server tushunmadi'],
    401 => ['Unauthorized', 'Autentifikatsiya talab etiladi'],
    403 => ['Forbidden', 'Ruxsat yo\'q – kirish taqiqlangan'],
    404 => ['Not Found', 'Sahifa yoki resurs topilmadi'],
    405 => ['Method Not Allowed', 'Bu metod ruxsat etilmagan'],
    429 => ['Too Many Requests', 'Juda ko\'p so\'rov – rate limit'],
    500 => ['Internal Server Error', 'Server ichki xatosi yuz berdi'],
    502 => ['Bad Gateway', 'Noto\'g\'ri gateway javobi'],
    503 => ['Service Unavailable', 'Xizmat hozir ishlamayapti'],
];

$code = isset($_GET['status']) ? (int)$_GET['status'] : 200;
if (!isset($statuses[$code])) {
    $code = 200;
}

http_response_code($code);

$name = $statuses[$code][0];
$desc = $statuses[$code][1];

$first = (int)($code / 100);
$colors = [
    2 => '#2e7d32',
    3 => '#1565c0',
    4 => '#e65100',
    5 => '#c62828',
];
$bg_colors = [
    2 => '#e8f5e9',
    3 => '#e3f2fd',
    4 => '#fff3e0',
    5 => '#ffebee',
];
$color = $colors[$first] ?? '#333';
$bg = $bg_colors[$first] ?? '#f5f5f5';

$categories = [
    '2xx' => [200, 201, 204],
    '3xx' => [301, 302, 304],
    '4xx' => [400, 401, 403, 404, 405, 429],
    '5xx' => [500, 502, 503],
];
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>HTTP <?= $code ?> – <?= htmlspecialchars($name) ?></title>
    <style>
        body { font-family: Arial; max-width: 750px; margin: 40px auto; padding: 0 16px; }
        h1 { color: #1F5C99; }
        .status-box { text-align: center; padding: 40px 20px; border-radius: 12px; margin: 24px 0; background: <?= $bg ?>; }
        .status-code { font-size: 96px; font-weight: bold; color: <?= $color ?>; line-height: 1; margin: 0; }
        .status-name { font-size: 24px; font-weight: bold; color: <?= $color ?>; margin: 8px 0 4px; }
        .status-desc { font-size: 16px; color: #555; }
        .categories { margin-top: 32px; }
        .cat-group { margin-bottom: 20px; }
        .cat-title { font-weight: bold; color: #1F5C99; font-size: 15px; margin-bottom: 8px; }
        .links { display: flex; flex-wrap: wrap; gap: 8px; }
        .links a { padding: 7px 14px; border-radius: 5px; text-decoration: none; font-size: 13px; font-weight: bold; border: 1px solid; }
        .c2 { background: #e8f5e9; color: #2e7d32; border-color: #a5d6a7; }
        .c3 { background: #e3f2fd; color: #1565c0; border-color: #90caf9; }
        .c4 { background: #fff3e0; color: #e65100; border-color: #ffcc80; }
        .c5 { background: #ffebee; color: #c62828; border-color: #ef9a9a; }
        .active-link { box-shadow: 0 0 0 2px currentColor; }
    </style>
</head>
<body>
<h1>HTTP Status Kodlar</h1>

<div class="status-box">
    <p class="status-code"><?= $code ?></p>
    <p class="status-name"><?= htmlspecialchars($name) ?></p>
    <p class="status-desc"><?= htmlspecialchars($desc) ?></p>
</div>

<div class="categories">
    <h3>Barcha kategoriyalar:</h3>
    <?php foreach ($categories as $cat => $codes): ?>
    <?php
        $n = (int)$cat[0];
        $cls = 'c' . $n;
    ?>
    <div class="cat-group">
        <div class="cat-title"><?= $cat ?> – <?= ['2' => 'Muvaffaqiyat', '3' => 'Yo\'naltirish', '4' => 'Mijoz xatosi', '5' => 'Server xatosi'][$n] ?></div>
        <div class="links">
            <?php foreach ($codes as $c): ?>
            <a href="?status=<?= $c ?>" class="<?= $cls ?> <?= $c === $code ? 'active-link' : '' ?>">
                <?= $c ?> <?= $statuses[$c][0] ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>
</body>
</html>
