<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мой сайт</title>
    <link rel="stylesheet" href="/journal/css/style.css">
</head>
<body>
<div id="wrapper">
    <header>
        <h1>Мой журнал</h1>
    </header>

    <nav>
        <a href="/journal/" class="<?= ($_SERVER['REQUEST_URI'] == '/journal/' || $_SERVER['REQUEST_URI'] == '/journal/index.php') ? 'active' : '' ?>">Главная</a>
        <a href="/journal/about" class="<?= (strpos($_SERVER['REQUEST_URI'], '/about') !== false) ? 'active' : '' ?>">Об авторе</a>
        <a href="/journal/feedback" class="<?= (strpos($_SERVER['REQUEST_URI'], '/feedback') !== false) ? 'active' : '' ?>">Обратная связь</a>
    </nav>

    <div class="content">
        <?php include 'views/' . $content_view; ?>
    </div>
</div>
</body>
</html>