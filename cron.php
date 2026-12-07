<?php

require_once __DIR__ . '/include.php';

try {
    $sql = file_get_contents(__DIR__ . '/sql/cron.sql');
    $count = $dbh->exec($sql);
    $logMessage = "Удалено пустых групп: " . $count . "\n";
    file_put_contents('/var/log/logErrors.log', $logMessage, FILE_APPEND);
} catch (Exception $exception) {
    $logMessage = "Ошибка крона " . $exception->getMessage();
    file_put_contents('/var/log/logErrors.log', $logMessage . "\n", FILE_APPEND);
}
