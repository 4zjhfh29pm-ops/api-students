<?php

require_once dirname(__DIR__) . '/include.php';

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    sendFailure('Некорректный запрос', 405);
}
$id = getPostParam('id');
$name = getPostParam('name');
if (empty($id) || empty($name)) {
    sendFailure('Не передан ID или имя');
} try {
    $sqlCheck = file_get_contents(dirname(__DIR__) . '/sql/update_groups_check.sql');
    $stmtcheck = $dbh->prepare($sqlCheck);
    $stmtcheck->execute([$id]);
    if ($stmtcheck->rowCount() === 0){
        sendFailure('Группа не найдена', 404);
    }
    $sqlName = file_get_contents(dirname(__DIR__) . '/sql/update_groups_name.sql');
    $stmtname = $dbh->prepare($sqlName);
    $stmtname->execute([$name, $id]);
    sendSuccess();
} catch (Exception $exception) {
    $log_message = "Ошибка обновления группы " . $exception->getMessage();
    file_put_contents('/var/log/errors.log', $log_message . "\n", FILE_APPEND);
    sendFailure('Ошибка сервера', 500);
}
