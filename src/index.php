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
    <h1 style="text-align: center">Домашняя работа "Feedback form"</h1>
</header>
<main>
    <form action="https://httpbin.org/post" method="POST">
        <div>
            <label>Имя пользователя</label>
            <input type="text" name="name" required>
        </div>
        <div>
            <label>e-mail пользователя</label>
            <input type="email" name="email" required>
        </div>
        <div>
            <label>Тип обращения</label>
            <select name="type">
                <option value="complaint">Жалоба</option>
                <option value="suggestion">Предложение</option>
                <option value="gratitude">Благодарность</option>
            </select>
        </div>
        <div>
            <label>Текст обращения</label>
            <textarea name="message"></textarea>
        </div>
        <div>
            <label>Вариант ответа:</label>
            <input type="checkbox" name="reply" value="sms" id="sms"> <label style="display:inline" for="sms">SMS</label>
            <input type="checkbox" name="reply" value="email" id="mail"> <label style="display:inline" for="mail">E-mail</label>
        </div>
        <button type="submit">Отправить</button>
    </form>
    <a href="/second.php">На вторую страницу</a>
</main>
<footer>
    <h2>Задание для самостоятельной работы</h2>
    <pre>
Собрать сайт из двух страниц.

1 страница: Сверстать форму обратной связи. Отправку формы осуществить на URL: https://httpbin.org/post. Добавить кнопку для перехода на 2 страницу.

2 страница: вывести на страницу результат работы функции get_headers. Загрузить код в удаленный репозиторий. Залить на хостинг.

Дано:

Header = слева логотип МосПолитеха, по центру название работы.

Footer = задание для самостоятельно работы (без описания).

Main 1{

Имя пользователя

e-mail пользователя

Тип обращения (жалоба, предложение, благодарность)

Текст обращения

Вариант ответа(смс, e-mail) (checkbox)

Кнопка отправить

Ссылка на 2 страницу

}

Main 2{

Результат работы функции get_headers вывести в textarea

}
    </pre>
</footer>
</body>
</html>