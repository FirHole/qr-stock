<?php 
require_once '../db.php'; 
$id = $_GET['id'] ?: null;
if ($id) {
    $stmt = $pdo->prepare(file_get_contents('info_by_id.sql'));
    $stmt->execute([$id]);
    $item = $stmt->fetch(PDO::FETCH_OBJ);
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Информация об оборудовании</title>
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
        <p>Система инвентаризации лабораторного оборудования</p>
    </footer>

</body>
</html>