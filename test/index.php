<?php 
require_once '../../db.php'; 
$stmt = $pdo->query('SELECT * FROM Equipment');
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет</title>
    <style>
        html, body {
            height: 100%;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #19171d;
            color: white;
        }
        header {
            background: #2e2e2e;
            color: #ffffff;
            padding: 10px 0;
            text-align: center;
        }
        main {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background: gray;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        footer {
            text-align: center;
            padding: 10px;
            background: #2e2e2e;
            color: white;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        .frame {
            background: #3f3b42;
            margin: 20px auto;
            border-radius: 10px;
            width: 90%;
        }
        .heading {
            color: #b5b6c4;
            margin: auto 20px;
            padding: 10px;
            font-size: 160%;
        }
        .text {
            margin: auto 20px;
            padding: 10px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Ваше оборудование</h1>
    </header>

    <!--<main>
        <table border="1">
        </table>
    </main>
    <=$items?>.forEach($item => {
            const div = document.createElement('div')
            div.className = 'frame'
            div.textContent = <=$item?>
            cont.appendChild(div)
    -->

    <div id="cont"></div>
    <?php foreach ($items as $item): ?> 
        <div class='frame'>
        <p class = 'heading'><?=$item['name']?></p>
        <p class = 'text'><?=$item['description']?></p>
    </div>
    <?php endforeach ?> 

</body>
</html>