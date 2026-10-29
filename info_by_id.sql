-- SELECT e.name, t.type_name FROM Equipment e LEFT JOIN Types t ON t.type_id = e.type_id
--  LEFT JOIN Statuses s ON s.status_id = o.status_id 
SELECT
	e.name, e.serial_number, t.type_name, s.status_name, sc.school_name, e.description
FROM Equipment e
LEFT JOIN Types t ON t.type_id = e.type_id
LEFT JOIN School sc ON sc.school_id = e.school_id

LEFT JOIN Operations last_o ON last_o.operation_id = (
    SELECT o.operation_id
    FROM Operations o
    WHERE o.equipment_id = e.equipment_id
    ORDER BY o.date DESC, o.operation_id DESC
    LIMIT 1
)
LEFT JOIN Statuses s ON s.status_id = last_o.status_id
WHERE e.equipment_id = ?