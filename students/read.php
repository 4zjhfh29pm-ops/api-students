<?php

require_once dirname(__DIR__) . '/include.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendFailure('Некорректный запрос', 405);
}
$id = getGetParam('id');
try {
    $sql = file_get_contents(dirname(__DIR__) . '/sql/read_students.sql');
    if (!is_null($id)) {
        $sql .= ' AND s.id = ?';
        $stmt = $dbh->prepare($sql);
        $stmt->execute([$id]);
    } else {
        $stmt = $dbh->query($sql);
    }
    $students = $stmt->fetchAll();
    if (!is_null($id) && empty($students)) {
        sendFailure('Студент не найден', 404);
    }
    sendSuccess($students);
} catch (Exception $exception) {
    $log_message = "Ошибка получения данных " . $exception->getMessage();
    file_put_contents('/var/log/errors.log', $log_message . "\n", FILE_APPEND);
    sendFailure('Ошибка сервера', 500);
}
