<?php
$work_title = "Домашняя работа Hello, World!";
$current_time = date('H:i:s')
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
</head>
<body>
<header>
    <img src="https://mospolytech.ru/upload/medialibrary/5fa/Logo_Polytech_rus_main.jpg" alt="Logo" style="max-width: 20%">
    <h1 style="text-align: center"><?= $work_title ?></h1>
</header>
<main>
    <h2>main</h2>
    Время на сервере: <?= $current_time ?>
</main>
<footer>
    <h2>Задание для самостоятельной работы</h2>
    <pre>
    Создать веб-страницу с динамическим контентом. Загрузить код в удаленный репозиторий. 

    Дано:

    Header = слева логотип МосПолитеха, по центру название работы.

    Footer = задание для самостоятельно работы (без описания).

    Main = любой html-элемент с адекватным динамическим контентом (пример Hello, World).

    Ссылка на репозиторий
    </pre>
</footer>
</body>
</html>