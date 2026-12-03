<?php

require_once dirname(__DIR__) . '/include.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendFailure('Некорректный запрос', 405);
}
$name = getPostParam('name');
$groupid = getPostParam('group_id');
if (empty($name)) {
    sendFailure('Имя не может быть пустым');
}
try {
    $sql = file_get_contents(dirname(__DIR__) . '/sql/create_students_name.sql');
    $stmt = $dbh->prepare($sql);
    $stmt->execute([$name]);
    $Newstud_id = $dbh->lastInsertId();
    if (!empty($groupid)) {
        $sql1 = file_get_contents(dirname(__DIR__) . '/sql/create_students_group.sql');
        $stmtGroup = $dbh -> prepare($sql1);
        $stmtGroup->execute([$Newstud_id, $groupid]);
    }
    sendSuccess();
} catch (Exception $exception) {
    $log_message = "Ошибка создания студента " . $exception->getMessage();
    file_put_contents('/var/log/errors.log', $log_message . "\n", FILE_APPEND);
    sendFailure('Ошибка сервера', 500);
}
