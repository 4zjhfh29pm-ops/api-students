<?php

require_once dirname(__DIR__) . '/include.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendFailure('Некорректный запрос', 405);
}
extract(checkAndPrepareParams($_POST, ['name'], ['groupId']));
try {
    $sql = file_get_contents(dirname(__DIR__) . '/sql/create_students_name.sql');
    $stmt = $dbh->prepare($sql);
    $stmt->execute(['name' => $name]);
    $newStudId = $dbh->lastInsertId();
    if (!empty($groupId)) {
        $sql1 = file_get_contents(dirname(__DIR__) . '/sql/create_students_group.sql');
        $stmtGroup = $dbh->prepare($sql1);
        $stmtGroup->execute(['newStudId' => $newStudId, 'groupId' => $groupId]);
    }
    sendSuccess();
} catch (Exception $exception) {
    $logMessage = "Ошибка создания студента " . $exception->getMessage();
    file_put_contents('/var/log/errors.log', $logMessage . "\n", FILE_APPEND);
    sendFailure('Ошибка сервера', 500);
}
