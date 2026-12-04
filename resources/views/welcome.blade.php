<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Мой первый проект на Laravel</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #1b1b1f;
            color: #f2f2f2;
            font-family: Arial, sans-serif;
        }
        .card {
            max-width: 560px;
            padding: 40px;
            border-radius: 12px;
            background: #26262c;
            border-left: 6px solid #f53003;
        }
        h1 { margin-top: 0; }
        p { line-height: 1.6; color: #c9c9d1; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Привет! Это мой проект на Laravel.</h1>
        <p>Я создал его через Composer командой <b>composer create-project</b>,
           запустил встроенный сервер через <b>php artisan serve</b>
           и изменил приветственную страницу.</p>
        <p>Эта страница — представление resources/views/welcome.blade.php.</p>
    </div>
</body>
</html>
