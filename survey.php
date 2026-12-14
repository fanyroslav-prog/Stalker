<?php
require_once __DIR__ . '/php/functions.php';
$submittedTime = null;
$errorMsg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if ($name !== '' && $email !== '') {
        $submittedTime = saveSurveyResponse([
            'name' => $name,
            'email' => $email,
            'location' => $_POST['location'] ?? '',
            'mutant' => $_POST['mutant'] ?? '',
            'faction' => $_POST['faction'] ?? '',
            'rating' => $_POST['rating'] ?? '5',
            'comment' => $_POST['comment'] ?? ''
        ]);
    } else {
        $errorMsg = 'Будь ласка, вкажіть ім’я та email.';
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Анкета опитування сталкерів — S.T.A.L.K.E.R. 2 (ЛР6)</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <h1>Анкета опитування: S.T.A.L.K.E.R. 2</h1>
        <nav>
            <ul class="nav-menu">
                <li><a class="menu-link" href="index.php">Головна</a></li>
                <li><a class="menu-link" href="survey.php">Анкета (POST)</a></li>
                <li><a class="menu-link" href="admin.php">Адмін-панель</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <?php if ($submittedTime): ?>
            <div style="background: #1f3b24; border: 1px solid #4caf50; padding: 14px; border-radius: 6px; margin-bottom: 16px;">
                <strong>Відповідь успішно збережено!</strong> Дата та час заповнення форми: <?= htmlspecialchars($submittedTime) ?>
            </div>
        <?php elseif ($errorMsg): ?>
            <div style="background: #4a1c1c; border: 1px solid #f44336; padding: 14px; border-radius: 6px; margin-bottom: 16px;">
                <?= htmlspecialchars($errorMsg) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="survey.php" style="display: flex; flex-direction: column; gap: 12px; max-width: 600px;">
            <label>Ім’я респондента: <input type="text" name="name" required style="width: 100%; padding: 8px;"></label>
            <label>Email респондента: <input type="email" name="email" required style="width: 100%; padding: 8px;"></label>
            <label>1. Улюблена локація Зони:
                <select name="location" style="width: 100%; padding: 8px;">
                    <option value="Залісся">Залісся (Мала Зона)</option>
                    <option value="Смітник">Смітник</option>
                    <option value="Рудий ліс">Рудий ліс</option>
                    <option value="Прип’ять">Прип’ять</option>
                </select>
            </label>
            <label>2. Найнебезпечніший мутант:
                <select name="mutant" style="width: 100%; padding: 8px;">
                    <option value="Кровосос">Кровосос</option>
                    <option value="Контролер">Контролер</option>
                    <option value="Химера">Химера</option>
                    <option value="Псевдогігант">Псевдогігант</option>
                </select>
            </label>
            <label>3. Улюблене угруповання:
                <input type="text" name="faction" placeholder="Наприклад: Воля, Долг, Варта" style="width: 100%; padding: 8px;">
            </label>
            <label>4. Оцінка гри (1–5):
                <input type="number" name="rating" min="1" max="5" value="5" style="width: 100%; padding: 8px;">
            </label>
            <label>5. Ваш відгук або побажання:
                <textarea name="comment" rows="3" style="width: 100%; padding: 8px;"></textarea>
            </label>
            <button type="submit" style="padding: 10px 20px; background: #ffcc00; color: #000; font-weight: bold; border: none; border-radius: 5px; cursor: pointer;">Надіслати анкету</button>
        </form>
    </main>
</body>
</html>
