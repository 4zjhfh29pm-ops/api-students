<?php

require_once dirname(__DIR__) . '/include.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendFailure('Некорректный запрос', 405);
}
$id = getPostParam('id');
if (empty($id)) {
    sendFailure('Ошибка клиента ', 400);
}
try {
    $sql = file_get_contents(dirname(__DIR__) . '/sql/delete_students.sql');
    $stmt = $dbh->prepare($sql);
    $stmt->execute([$id]);
    if ($stmt->rowCount() > 0) {
        sendSuccess();
    } else {
        sendFailure('Студент не найден', 404);
    }
} catch (Exception $exception) {
    $log_message = "Ошибка удаления студента " . $exception->getMessage();
    file_put_contents('/var/log/errors.log', $log_message . "\n", FILE_APPEND);
    sendFailure('Ошибка сервера', 500);
}
