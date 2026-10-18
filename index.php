<?php 
require_once '../db.php'; 
$stmt = $pdo->query(file_get_contents('equipment_list.sql'));
$equipment = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мой тестовый сайт</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
        }
        header {
            background: #35424a;
            color: #ffffff;
            padding: 20px 0;
            text-align: center;
        }
        main {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background: #ffffff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        footer {
            text-align: center;
            padding: 10px;
            background: #333;
            color: white;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>

    <header>
        <h1>Добро пожаловать на тестовый сайт</h1>
    </header>

    <main>
        <table border="1">
            <!-- <tr>
                <th></th>
                <th></th>
                <th></th>
            </tr> -->

            <?php foreach ($equipment as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= htmlspecialchars($item['serial_number']) ?></td>
                    <td><?= htmlspecialchars($item['type_name']) ?></td>
                    <td><?= htmlspecialchars($item['status_name']) ?></td>
                    <td><?= htmlspecialchars($item['school_name']) ?></td>
                    <td><?= htmlspecialchars($item['description']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </main>

    <footer>
        <p>&copy; 2026 Тестовая страница</p>
    </footer>

</body>
</html>