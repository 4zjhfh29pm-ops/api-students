<?php
require_once __DIR__ . '/../include.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? null;
    $groupid = $_POST['group_id'] ?? null;
    if (empty($name)) {
        http_response_code(400);
        echo json_encode(['error' => 'Имя не может быть пустым']);
        exit;
    }
    try{
        $stmt = $dbh->prepare("INSERT INTO students (name) VALUES (?)");
        $stmt->execute([$name]);
        $Newstud_id = $dbh->lastInsertId();
        if (!empty($groupid)) {
            $stmtGroup = $dbh -> prepare("INSERT INTO students_groups (stud_id, group_id) VALUES (?, ?)");
            $stmtGroup->execute([$Newstud_id, $groupid]);
        }
        http_response_code(201);
        echo json_encode(['success' => 'Студент создан']);
        exit;
    } catch (PDOException $e) {
        $log_message = "Ошибка создания студента " . $e->getMessage();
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