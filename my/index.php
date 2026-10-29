<?php 
require_once '../../db.php'; 
$cur_room = htmlspecialchars($_GET['room'] ?: $rooms[0]['room']);
$stmt = $pdo->prepare(file_get_contents('../list_by_room.sql'));
$stmt->execute([$cur_room]);
$items = $stmt->fetchAll();

$rooms = $pdo->query('SELECT * FROM Rooms')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Личный кабинет</title>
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
</head>
<body>
    <header id='header'>
        <h2 style='color: #bbbbbb'>Ваше оборудование</h2>  
    </header>

    <div class='room_frame'>
        <?php foreach ($rooms as $room):
            $room_name = htmlspecialchars($room['room'])?>
            <button
                class='room_btn'
                style="<?=($cur_room == $room_name) ? 'background-color: #2c3535' : ''?>"
                onclick='change_room(this)'
                room='<?=$room_name?>'>
                <?=$room_name?>
            </button>
        <?php endforeach?>
    </div>

    <?php
    $types = [];

    foreach ($items as $item) {
        $types[$item['type_name']][] = $item;
    }

    foreach ($types as $type => $group):?>
        <div>
            <div class='type_frame'>
                <button class='type' onclick='toggle(this)'>v <?=$type?></button>
                <button class='new_btn' onclick='new_item(this)'>+</button>
            </div>

            <div class='item_cont'>
                <?php foreach ($group as $item):?> 
                    <div class='frame'>
                        <p class='heading'><?=$item['name']?></p>
                        <p class='text' style='display: inline'>Статус: <?=$item['status_name'] ?: '[не найден]'?></p>
                        <button class='change_btn'>изменить</button>
                        <p class='text'><?=$item['description']?></p>
                    </div>
                <?php endforeach?> 
            </div>
        </div>
    <?php endforeach?>

    <div class='aligner'>
        <button class='new_btn' onclick='new_gui(this)' style='margin-top: 10px'>+</button>
    </div>

    <div class='new_frame' id='new_frame'>
        <h3 style='text-align: center; color: #bbbbbb'>Новое оборудование</h3>
        <input type='text' class='new_inp' name='type' style='display: none' placeholder='Новый тип'/>
        <input type='text' class='new_inp' name='name' placeholder='Название'/>
        <input type='text' class='new_inp' name='serial_number' placeholder='Серийный номер (необязательно)'/>
        <input type='text' class='new_inp' name='desc' placeholder='Описание (необязательно)'/>
        <button class='new_add_btn' onclick='add_eq(this.parentElement)'>Добавить</button>
    </div>
    <!--add Тип оборудования     (Школа)-->

    <!--<p><=json_encode($cur_room['room'])?></p>-->

    <script>
        function change_room(button) {
            document.querySelectorAll('.room_btn').forEach(btn => {
                btn.style.backgroundСolor = '#3b3131'
            })
            button.style.backgroundСolor = '#2c3535'

            window.location.href = '?room=' + encodeURIComponent(button.getAttribute('room'))
        }

        const new_frame = document.getElementById('new_frame')

        function new_gui(button) {
            if (new_frame.style.display === 'block' &&
                new_frame.previousElementSibling.querySelector('.new_btn') === button) {
                new_frame.style.display = 'none'
                button.textContent = '+'
            } else {
                if (new_frame.previousElementSibling.className === 'type_frame') {
                    new_frame.previousElementSibling.querySelector('.new_btn').textContent = '+'
                }
                if (new_frame.previousElementSibling.className === 'aligner') {
                    new_frame.previousElementSibling.querySelector('.new_btn').textContent = '+'
                    new_frame.querySelector('input[name="type"]').style.display = 'none'
                }

                button.parentElement.after(new_frame)
                new_frame.style.display = 'block'
                button.textContent = '-'

                if (button.parentElement.className === 'aligner') {
                    new_frame.querySelector('input[name="type"]').style.display = 'block'
                }
            }
        }

        function toggle(button) {
            const div = button.parentElement.parentElement.querySelector('.item_cont')
            if (div.style.display === 'none') {
                div.style.display = 'block'
                button.parentElement.querySelector('.new_btn').style.display = 'block'
                button.textContent = 'v' + button.textContent.slice(1)
            } else {
                div.style.display = 'none'
                button.textContent = '>' + button.textContent.slice(1)
                const new_btn = button.parentElement.querySelector('.new_btn')
                new_btn.style.display = 'none'

                if (new_btn.textContent === '-') {
                    new_item(new_btn)
                }
            }
        }

        function add_eq(div) {
            /*div.querySelector('input[name="type"]')*/

            if (new_frame.previousElementSibling.className === 'type_frame') {
                alert(new_frame.previousElementSibling)
            } else {
                alert(div.querySelector('input[name="type"]').value)
            }


            <?php
                $stmt = $pdo->prepare('INSERT INTO Equipment (name, serial_number, type_id, description, room) VALUES (:n, :s, :t, :d, :r)');
                $stmt->execute([
                    
                ]);
            ?>
        }
    </script>
</body>
</html>