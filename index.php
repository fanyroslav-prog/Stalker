<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>S.T.A.L.K.E.R. 2 - Головна (Лаб 8)</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
</head>
<body>
    <div class="top-utility-bar">
        <span>Час Зони (AJAX): <strong id="clock">Завантаження...</strong></span>
        <div>
            <button class="btn-action" onclick="setDarkTheme()">Нічна тема</button>
            <button class="btn-action btn-secondary" onclick="setLightTheme()">Денна тема</button>
        </div>
    </div>
    <header class="site-header">
        <h1>S.T.A.L.K.E.R. 2: Heart of Chornobyl</h1>
        <nav>
            <ul class="nav-menu">
                <li><a class="menu-link" href="index.php">Головна</a></li>
                <li><a class="menu-link" href="about.html">Про гру</a></li>
                <li><a class="menu-link" href="events.html">Презентації</a></li>
                <li><a class="menu-link" href="mutants.html">Мутанти</a></li>
                <li><a class="menu-link" href="admin.php">Admin (HTML)</a></li>
                <li><a class="menu-link" href="php/json.php" target="_blank">JSON API</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h2>Ласкаво просимо до Зони!</h2>
        <p>S.T.A.L.K.E.R. 2: Heart of Chornobyl — це продовження культової серії ігор від української студії GSC Game World.</p>
        <img src="img/Zona.jpg" alt="S.T.A.L.K.E.R. 2 Art" width="600" style="max-width:100%; border-radius:6px;">
        <div class="card-box comment-form">
            <h3>Додати коментар (AJAX + REST API)</h3>
            <form id="comment-form" onsubmit="addComment(); return false;">
                <input type="text" name="name" placeholder="Введіть нікнейм" required>
                <textarea name="comment" rows="3" placeholder="Введіть коментар..." required></textarea>
                <button class="btn-action" type="submit">Додати коментар</button>
            </form>
        </div>
        <div class="card-box">
            <h3>Коментарі в реальному часі</h3>
            <div id="comments-container"></div>
        </div>
    </main>
    <footer class="site-footer">
        <p>&copy; 2026 GSC Game World. Лабораторна робота №8 — Станіслав Баланюк (1КН-23б).</p>
    </footer>
    <script src="js/main.js"></script>
</body>
</html>
