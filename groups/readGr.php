<?php
require_once __DIR__ . '/../include.php';
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = $_GET['id'] ?? null;
    try {
        $sql = "SELECT id, name FROM groups WHERE deleted=0 ";
        if ($id !== null) {
            $sql .= "AND id = ?";
            $stmt = $dbh->prepare($sql);
            $stmt->execute([$id]);
        }else{
            $stmt = $dbh->prepare($sql);
            $stmt->execute();
        }
        $groups = $stmt->fetchAll();
        if ($id !== null && empty($groups)) {
            http_response_code(404);
            echo json_encode(['error' => 'Группа не найдена']);
            exit;
        }
        http_response_code(200);
        echo json_encode(['success' => $groups]);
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