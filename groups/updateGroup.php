<?php

require_once dirname(__DIR__) . '/include.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendFailure('Некорректный запрос', 405);
}
extract(checkAndPrepareParams($_POST, ['name', 'id'], []));
try {
    $sqlCheck = file_get_contents(dirname(__DIR__) . '/sql/update_groups_check.sql');
    $stmtCheck = $dbh->prepare($sqlCheck);
    $stmtCheck->execute(['id' => $id]);
    if ($stmtCheck->rowCount() === 0){
        sendFailure('Группа не найдена', 404);
    }
    $sqlName = file_get_contents(dirname(__DIR__) . '/sql/update_groups_name.sql');
    $stmtName = $dbh->prepare($sqlName);
    $stmtName->execute(['name' => $name, 'id' => $id]);
    sendSuccess();
} catch (Exception $exception) {
    $logMessage = "Ошибка обновления группы " . $exception->getMessage();
    file_put_contents('/var/log/errors.log', $logMessage . "\n", FILE_APPEND);
    sendFailure('Ошибка сервера', 500);
}
