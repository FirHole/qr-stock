<?php 
require_once '../db.php'; 
$id = isset($_GET['id']) ? $_GET['id'] : null;
if ($id) {
    $stmt = $pdo->prepare(file_get_contents('info_by_id.sql'));
    $stmt->execute([$id]);
    $item = $stmt->fetch(PDO::FETCH_OBJ);
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Информация об оборудовании</title>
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
            font-size: 20px;
        }
        .heading {
            font-size: 160%;
            color: #b5b6c4;
            margin: auto 20px;
        }
        .text {
            margin: auto 20px;
            padding: 10px;
        }
    </style>
</head>
<body>

    <header>
        <h1><?=$item->name?></h1>
    </header>

    <!--<main>
        <table border="1">
            <?php if ($item) { ?>
                <tr>
                    <td><?= $item->name ?></td>
                    <td><?= $item->serial_number ?></td>
                    <td><?= $item->type_name ?></td>
                    <td><?= $item->status_name ?></td>
                    <td><?= $item->school_name ?></td>
                    <td><?= $item->description ?></td>
                </tr>
            <?php } ?>
        </table>
    </main>-->

    <div class='frame'>
        <p class = 'heading'>Статус</p>
        <p class = 'text'><?=$item->status_name?></p>
    </div>

    <div class='frame'>
        <p class = 'heading'>Описание</p>
        <p class = 'text'><?=$item->description?></p>
    </div>

    <footer>
        <p>&copy; 2026 Тестовая страница</p>
    </footer>

</body>
</html>