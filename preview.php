<?php
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$jsonUrl = $scheme . '://' . $host . $basePath . '/php/json.php';

$raw = @file_get_contents($jsonUrl);
if ($raw === false) {
    // Локальний fallback при запуску через CLI без мережевого петльового запиту
    ob_start();
    include __DIR__ . '/php/json.php';
    $raw = ob_get_clean();
}
$surveys = json_decode($raw, true) ?? [];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Preview анкет у HTML-таблиці — ЛР8 Бонус</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <h1>Відображення анкет із json.php у HTML-таблиці</h1>
        <nav>
            <ul class="nav-menu">
                <li><a class="menu-link" href="index.php">Головна</a></li>
                <li><a class="menu-link" href="api_client.php">API ВНТУ (ЛР8)</a></li>
                <li><a class="menu-link" href="php/json.php" target="_blank">JSON Анкет</a></li>
                <li><a class="menu-link" href="preview.php">Preview Анкет</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h2>Відповіді респондентів (отримано з php/json.php)</h2>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Дата</th><th>Ім’я</th><th>Email</th><th>Локація</th><th>Мутант</th><th>Фракція</th><th>Оцінка</th><th>Коментар</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($surveys as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['submitted_at'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['email'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['location'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['mutant'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['faction'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['rating'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['comment'] ?? '') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
