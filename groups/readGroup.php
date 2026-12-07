<?php

require_once dirname(__DIR__) . '/include.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendFailure('Некорректный запрос', 405);
}
extract(checkAndPrepareParams($_GET, ['id'], []));
try {
    $sql = file_get_contents(dirname(__DIR__) . '/sql/read_groups.sql');
    if (!is_null($id)) {
        $sql .= ' AND id = :id';
        $stmt = $dbh->prepare($sql);
        $stmt->execute(['id' => $id]);
    } else {
        $stmt = $dbh->prepare($sql);
        $stmt->execute();
    }
    $groups = $stmt->fetchAll();
    if (!is_null($id) && empty($groups)) {
        sendFailure('Группа не найдена', 404);
    }
    sendSuccess($groups);
} catch (Exception $exception) {
    $log_message = "Ошибка получения данных " . $exception->getMessage();
    file_put_contents('/var/log/errors.log', $log_message . "\n", FILE_APPEND);
    sendFailure('Ошибка сервера', 500);
}