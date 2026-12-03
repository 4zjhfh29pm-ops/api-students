<?php

require_once dirname(__DIR__) . '/include.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendFailure('Некорректный запрос', 405);
}
$name = getPostParam('name');
if (empty($name)) {
    sendFailure('Имя не может быть пустым');
}
try {
    $sql = file_get_contents(dirname(__DIR__) . '/sql/create_groups.sql');
    $stmt = $dbh->prepare($sql);
    $stmt->execute([$name]);
    sendSuccess();
} catch (Exception $exception) {
    $log_message = "Ошибка создания группы " . $exception->getMessage();
    file_put_contents('/var/log/errors.log', $log_message . "\n", FILE_APPEND);
    sendFailure('Ошибка сервера', 500);
}
