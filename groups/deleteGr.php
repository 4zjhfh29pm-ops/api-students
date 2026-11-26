<?php
require_once __DIR__ . '/../include.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['error' => 'Ошибка клиента ']);
        exit;
    }
    try {
        $stmt = $dbh->prepare("UPDATE groups SET deleted = 1 WHERE id = ? AND deleted=0");
        $stmt->execute([$id]);
        if ($stmt->rowCount() >0) {
            http_response_code(200);
            echo json_encode(['success' => 'Группа удалена']);
            exit;
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Группа не найдена']);
            exit;
        }
    } catch (PDOException $e) {
        $log_message = "Ошибка удаления группы " . $e->getMessage();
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