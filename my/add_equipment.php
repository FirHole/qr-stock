<?php
require_once '../../db.php';

$data = json_decode(file_get_contents('php://input'), true);

$stmt = $pdo->prepare(
    'INSERT INTO Equipment
    (name, serial_number, type_id, description, room)
    VALUES (:n, :s, :t, :d, :r)'
);

$stmt->execute([
    ':n' => $data['name'],
    ':s' => $data['serial_number'],
    ':t' => $data['type_id'],
    ':d' => $data['description'],
    ':r' => $data['room']
]);

echo 'OK';
?>