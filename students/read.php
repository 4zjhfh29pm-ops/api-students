<?php
require_once __DIR__ . '/../include.php';
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = $_GET['id'] ?? null;
    try {
        $sql = "SELECT students.id, students.name, groups.id AS group_id, groups.name AS group_name 
FROM students LEFT JOIN students_groups ON students.id = students_groups.stud_id
LEFT JOIN groups ON students_groups.group_id = groups.id WHERE students.deleted =0 AND (groups.deleted =0 OR groups.id IS NULL)";
        if ($id !== null) {
            $sql .= "AND students.id = ?";
            $stmt = $dbh->prepare($sql);
            $stmt->execute([$id]);
        }else {
            $stmt = $dbh->query($sql);
        }
        $students = $stmt->fetchAll();
        if ($id !== null && empty($students)) {
            http_response_code(404);
            echo json_encode(['error' => 'Студент не найден']);
            exit;
        }
        http_response_code(200);
        echo json_encode(['success' => $students]);
        exit;
    } catch (PDOException $e) {
        $log_message = "Ошибка получения данных " . $e->getMessage();
        file_put_contents('/var/log/errors.log', $log_message . "\n", FILE_APPEND);
        http_response_code(500);
        echo json_encode(['error' => 'Ошибка сервера']);
        exit;
    }
}else{
    http_response_code(405);
    echo json_encode(['error'=>'Некорректный запрос']);
    exit;
}