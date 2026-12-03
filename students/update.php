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
    $sqlCheck = file_get_contents(dirname(__DIR__) . '/sql/update_students_check.sql');
    $stmtcheck = $dbh->prepare($sqlCheck);
    $stmtcheck->execute([$id]);
    if ($stmtcheck->rowCount() === 0) {
        sendFailure('Студент не найден', 404);
    }
    $sqlName = file_get_contents(dirname(__DIR__) . '/sql/update_students_name.sql');
    $stmtname = $dbh->prepare($sqlName);
    $stmtname->execute([$name, $id]);
    if (isset($_POST['group_id'])) {
        $groupId = $_POST['group_id'];
        $sqlDel = file_get_contents(dirname(__DIR__) . '/sql/update_students_delete.sql');
        $stmtdel = $dbh->prepare($sqlDel);
        $stmtdel->execute([$id]);
        if (!empty($groupId)) {
            $sql = file_get_contents(dirname(__DIR__) . '/sql/update_students_group.sql');
            $stmtgroup = $dbh->prepare($sql);
            $stmtgroup->execute([$id, $groupId]);
        }
    }
    sendSuccess();
} catch (Exception $exception) {
    $log_message = "Ошибка обновления студента " . $exception->getMessage();
    file_put_contents('/var/log/errors.log', $log_message . "\n", FILE_APPEND);
    sendFailure('Ошибка сервера', 500);
}