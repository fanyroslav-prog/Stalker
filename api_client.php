<?php
$url = 'http://lab.vntu.org/api-server/lab8.php?user=student&pass=p@ssw0rd';
$rawJson = @file_get_contents($url);

if ($rawJson === false && function_exists('curl_init')) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $rawJson = curl_exec($ch);
    curl_close($ch);
}

$decoded = json_decode($rawJson);
$people = [];
if (is_array($decoded)) {
    $people = $decoded;
} elseif (is_object($decoded)) {
    foreach ($decoded as $val) {
        if (is_array($val)) {
            $people = array_merge($people, $val);
        }
    }
    if (empty($people)) {
        $people[] = $decoded;
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>REST API Клієнт (lab8.php) — ЛР8</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <h1>Отримання даних JSON через REST API (lab8.php)</h1>
        <nav>
            <ul class="nav-menu">
                <li><a class="menu-link" href="index.php">Головна</a></li>
                <li><a class="menu-link" href="api_client.php">API ВНТУ (ЛР8)</a></li>
                <li><a class="menu-link" href="php/json.php" target="_blank">JSON Анкет (Бонус)</a></li>
                <li><a class="menu-link" href="preview.php">Preview Анкет (Бонус)</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h2>Таблиця отриманих записів</h2>
        <?php if (!empty($people)): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <?php foreach (array_keys((array)$people[0]) as $col): ?>
                            <th><?= htmlspecialchars($col) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($people as $person): ?>
                        <tr>
                            <?php foreach ((array)$person as $val): ?>
                                <td><?= htmlspecialchars(is_scalar($val) ? (string)$val : json_encode($val, JSON_UNESCAPED_UNICODE)) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Не вдалося отримати дані з <?= htmlspecialchars($url) ?></p>
        <?php endif; ?>
    </main>
</body>
</html>
