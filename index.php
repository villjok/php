<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторные работы</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-image: url('cateek.jpg'); 
            background-size: cover;
            background-position: left center; 
            background-attachment: fixed;
            background-repeat: no-repeat;
            
            color: #f0f4f8; 
            font-family: 'Segoe UI', 'Poppins', system-ui, sans-serif;
            line-height: 1.6;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 2% 0 45%; 
            background: rgba(20, 35, 55, 0.6);
            backdrop-filter: blur(8px);
            border-radius: 28px;
            box-shadow: 0 10px 40px rgba(0, 50, 100, 0.4);
            overflow: hidden;
            padding: 40px 50px;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        h1 {
            color: #a0d8ff; 
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: -0.3px;
            font-size: 2.2rem;
            margin-bottom: 15px;
            text-align: center;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        h2 {
            color: #b8e2ff;
            font-size: 1.4rem;
            font-weight: 700;
            margin-top: 30px;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 1px solid rgba(160, 216, 255, 0.3);
        }

        ul {
            list-style: none; 
            padding: 0;
            margin-bottom: 20px;
        }

        li {
            margin-bottom: 8px;
        }

        .lab-link {
            display: block;
            background: rgba(255, 255, 255, 0.05);
            color: #d0dce8;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 10px;
            transition: all 0.25s ease;
            border: 1px solid rgba(255, 255, 255, 0.05);
            font-size: 1.05rem;
        }

        .lab-link:hover {
            background: rgba(255, 160, 80, 0.15);
            color: #ffcda0;
            border-color: rgba(255, 160, 80, 0.4);
            transform: translateX(8px);
        }

        .cat-emoji {
            font-size: 2.5rem;
            display: block;
            text-align: center;
            margin-bottom: 10px;
        }

        @media (max-width: 992px) {
            .container {
                margin: 0 auto;
                max-width: 100%;
                padding: 25px 20px;
            }
            body {
                background-position: center center;
            }
            h1 { font-size: 1.8rem; }
            h2 { font-size: 1.2rem; }
        }
    </style>
</head>
<body>
<div class="container">
    <span class="cat-emoji">🐈</span>
    <h1>Лабораторные работы</h1>

    <h2>Лабораторная работа №1</h2>
    <ul>
        <li><a href="phpinfo.php" class="lab-link">1. Информация о PHP (phpinfo)</a></li>
        <li><a href="lab1/vars.php" class="lab-link">2. Переменные и типы (vars.php)</a></li>
        <li><a href="lab1/if.php" class="lab-link">3. Конструкции if-elseif-else (if.php)</a></li>
        <li><a href="lab1/switch.php" class="lab-link">4. Конструкция switch (switch.php)</a></li>
        <li><a href="lab1/match.php" class="lab-link">5. Конструкция match (match.php)</a></li>
        <li><a href="lab1/array.php" class="lab-link">6. Массивы (array.php)</a></li>
        <li><a href="lab1/constant.php" class="lab-link">7. Константы (constant.php)</a></li>
    </ul>

    <h2>Лабораторная работа №2 (Циклы и функции)</h2>
    <ul>
        <li><a href="lab2/for.php" class="lab-link">1. Цикл for (нечетные числа)</a></li>
        <li><a href="lab2/while.php" class="lab-link">2. Цикл while (вывод слова)</a></li>
        <li><a href="lab2/table.php" class="lab-link">3. Таблица умножения (table.php)</a></li>
        <li><a href="lab2/menu.php" class="lab-link">4. Меню через foreach (menu.php)</a></li>
        <li><a href="lab2/swap.php" class="lab-link">5. Функции swap и map (swap.php)</a></li>
        <li><a href="lab2/gettable.php" class="lab-link">6. Функция getTable (gettable.php)</a></li>
        <li><a href="lab2/getmenu.php" class="lab-link">7. Функция getMenu (getmenu.php)</a></li>
    </ul>

    <h2>Лабораторная работа №3 (Встроенные функции и макет)</h2>
    <ul>
        <li><a href="lab3/index.php" class="lab-link">1. Макет сайта школы (index.php)</a></li>
        <li><a href="lab3/strings.php" class="lab-link">2. Обработка строк (strings.php)</a></li>
        <li><a href="lab3/date.php" class="lab-link">3. Дата и время (date.php)</a></li>
        <li><a href="lab3/constants.php" class="lab-link">4. Константы PHP (constants.php)</a></li>
        <li><a href="lab3/functions.php" class="lab-link">5. Функции модулей (functions.php)</a></li>
    </ul>

    <h2>Лабораторная работа №4 (Обработка форм)</h2>
    <ul>
        <li><a href="lab4/index.php" class="lab-link">1. Сайт с GET-запросами (index.php)</a></li>
        <li><a href="lab4/calculator.php" class="lab-link">2. Онлайн-калькулятор (calculator.php)</a></li>
    </ul>

    <h2>Лабораторная работа №5 (Работа с файлами)</h2>
    <ul>
        <li><a href="lab5/file.php" class="lab-link">1. Гостевая книга (file.php)</a></li>
        <li><a href="lab5/upload.php" class="lab-link">2. Загрузка файлов (upload.php)</a></li>
        <li><a href="lab5/upload/index.php" class="lab-link">3. Галерея загруженных изображений</a></li>
    </ul>

    <h2>Лабораторная работа №6 (Cookie и Сессии)</h2>
    <ul>
        <li><a href="lab6/cookie.php" class="lab-link">1. Счетчик посещений на Cookie (cookie.php)</a></li>
        <li><a href="lab6/session/page1.php" class="lab-link">2. Сессии (1)</a></li>
        <li><a href="lab6/session/page2.php" class="lab-link">3. Сессии (2)</a></li>
        <li><a href="lab6/session/page3.php" class="lab-link">4. Сессии (3)</a></li>
    </ul>

    <h2>Лабораторная работа №7 (ООП)</h2>
    <ul>
        <li><a href="lab7/users.php" class="lab-link">1. Классы User и SuperUser (users.php)</a></li>
    </ul>

    <h2>Лабораторная работа №8 (Базы данных MySQL)</h2>
    <ul>
        <li><a href="lab8/gbook.php" class="lab-link">1. Гостевая книга (gbook.php)</a></li>
    </ul>
</div>
</body>
</html>
