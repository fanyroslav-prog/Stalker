<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Admin / Моніторинг PDA — S.T.A.L.K.E.R. 2</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
</head>
<body>
    <header class="site-header">
        <h1>Панель моніторингу коментарів (REST API)</h1>
        <nav>
            <ul class="nav-menu">
                <li><a class="menu-link" href="index.php">Головна</a></li>
                <li><a class="menu-link" href="php/json.php" target="_blank">Відкрити JSON API</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <div id="comments-container" class="card-box">Завантаження даних з php/json.php...</div>
    </main>
    <script>
        function escapeHtml(text) {
            return $('<div>').text(text).html();
        }
        $.ajax({
            url: 'php/json.php',
            dataType: 'json',
            success: function(data) {
                var html = '<h2>Всього коментарів: ' + data.count + '</h2>';
                $.each(data.comments, function(index, item) {
                    html += '<div class="comment-item"><strong>' + escapeHtml(item.user) + ':</strong> ' + escapeHtml(item.comment) + '</div>';
                });
                $('#comments-container').html(html);
            },
            error: function() {
                $('#comments-container').html('<p>Помилка отримання даних із php/json.php</p>');
            }
        });
    </script>
</body>
</html>
