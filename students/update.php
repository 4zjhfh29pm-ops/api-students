<?php

require_once dirname(__DIR__) . '/include.php';

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    sendFailure('Некорректный запрос', 405);
}
extract(checkAndPrepareParams($_POST,['name', 'id'], ['groupId'] ));
try {
    $sqlCheck = file_get_contents(dirname(__DIR__) . '/sql/update_students_check.sql');
    $stmtCheck = $dbh->prepare($sqlCheck);
    $stmtCheck->execute(['id'=> $id]);
    if ($stmtCheck->rowCount() === 0) {
        sendFailure('Студент не найден', 404);
    }
    $sqlName = file_get_contents(dirname(__DIR__) . '/sql/update_students_name.sql');
    $stmtName = $dbh->prepare($sqlName);
    $stmtName->execute(['name' => $name, 'id' => $id]);
    if (!empty($groupId)) {
        $sqlDel = file_get_contents(dirname(__DIR__) . '/sql/update_students_delete.sql');
        $stmtDel = $dbh->prepare($sqlDel);
        $stmtDel->execute(['id' => $id]);
        $sql = file_get_contents(dirname(__DIR__) . '/sql/update_students_group.sql');
        $stmtGroup = $dbh->prepare($sql);
        $stmtGroup->execute(['id' => $id, 'groupId' => $groupId]);
    }
    sendSuccess();
} catch (Exception $exception) {
    $logMessage = "Ошибка обновления студента " . $exception->getMessage();
    file_put_contents('/var/log/errors.log', $logMessage . "\n", FILE_APPEND);
    sendFailure('Ошибка сервера', 500);
}