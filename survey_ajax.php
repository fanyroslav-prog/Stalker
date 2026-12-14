<?php
require_once __DIR__ . '/php/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'])) {
    header('Content-Type: application/json; charset=utf-8');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if ($name === '' || $email === '') {
        echo json_encode(['ok' => false, 'message' => 'Заповніть ім’я та email!'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    $time = saveSurveyResponse([
        'name' => $name,
        'email' => $email,
        'location' => $_POST['location'] ?? '',
        'mutant' => $_POST['mutant'] ?? '',
        'faction' => $_POST['faction'] ?? '',
        'rating' => $_POST['rating'] ?? '5',
        'comment' => $_POST['comment'] ?? ''
    ]);
    echo json_encode(['ok' => true, 'submitted_at' => $time], JSON_UNESCAPED_UNICODE);
    exit;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Анкета опитування через AJAX — ЛР7</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
</head>
<body>
    <header class="site-header">
        <h1>Анкета опитування (AJAX jQuery)</h1>
        <nav>
            <ul class="nav-menu">
                <li><a class="menu-link" href="index.php">Головна</a></li>
                <li><a class="menu-link" href="jokes.html">Жарти (AJAX)</a></li>
                <li><a class="menu-link" href="survey_ajax.php">Анкета AJAX</a></li>
                <li><a class="menu-link" href="table_api.html">Таблиця API (Бонус)</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <div id="ajax-result" style="margin-bottom: 15px;"></div>
        <form id="survey-form" style="display: flex; flex-direction: column; gap: 10px; max-width: 600px;">
            <input type="hidden" name="ajax" value="1">
            <label>Ім’я: <input type="text" name="name" required style="width: 100%; padding: 8px;"></label>
            <label>Email: <input type="email" name="email" required style="width: 100%; padding: 8px;"></label>
            <label>Улюблена локація:
                <select name="location" style="width: 100%; padding: 8px;">
                    <option value="Залісся">Залісся</option>
                    <option value="Рудий ліс">Рудий ліс</option>
                    <option value="Прип’ять">Прип’ять</option>
                </select>
            </label>
            <label>Небезпечний мутант: <input type="text" name="mutant" value="Кровосос" style="width: 100%; padding: 8px;"></label>
            <label>Фракція: <input type="text" name="faction" value="Воля" style="width: 100%; padding: 8px;"></label>
            <label>Оцінка: <input type="number" name="rating" min="1" max="5" value="5" style="width: 100%; padding: 8px;"></label>
            <label>Коментар: <textarea name="comment" rows="3" style="width: 100%; padding: 8px;"></textarea></label>
            <button type="submit" style="padding: 10px 20px; background: #ffcc00; color: #000; font-weight: bold; border: none; border-radius: 5px; cursor: pointer;">Надіслати через AJAX</button>
        </form>
    </main>
    <script>
        $('#survey-form').on('submit', function(e) {
            e.preventDefault();
            $.post('survey_ajax.php', $(this).serialize(), function(res) {
                if (res.ok) {
                    $('#ajax-result').html('<div style="background:#1f3b24;border:1px solid #4caf50;padding:12px;border-radius:6px;">Анкету надіслано без перезавантаження! Час: <strong>' + res.submitted_at + '</strong></div>');
                    $('#survey-form')[0].reset();
                } else {
                    $('#ajax-result').html('<div style="color:#ff6b6b;">' + res.message + '</div>');
                }
            }, 'json');
        });
    </script>
</body>
</html>
