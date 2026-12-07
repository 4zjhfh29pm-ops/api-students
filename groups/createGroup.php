<?php

require_once dirname(__DIR__) . '/include.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendFailure('Некорректный запрос', 405);
}
extract(checkAndPrepareParams($_POST, ['name'], []));
try {
    $sql = file_get_contents(dirname(__DIR__) . '/sql/create_groups.sql');
    $stmt = $dbh->prepare($sql);
    $stmt->execute(['name' => $name]);
    sendSuccess();
} catch (Exception $exception) {
    $logMessage = "Ошибка создания группы " . $exception->getMessage();
    file_put_contents('/var/log/errors.log', $logMessage . "\n", FILE_APPEND);
    sendFailure('Ошибка сервера', 500);
}
