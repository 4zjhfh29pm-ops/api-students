<?php
require_once __DIR__ . "/include.php";
try{
    $sql = "UPDATE groups SET deleted =1 WHERE deleted=0 AND id NOT IN (SELECT DISTINCT group_id FROM students_groups INNER
JOIN students ON students_groups.stud_id = students.id WHERE students.deleted = 0)";
    $dbh->exec($sql);
    $count = $dbh->exec($sql);
    $logMessage = "Удалено пустых групп: " . $count . "\n";
    file_put_contents('/var/log/errors.log', $logMessage, FILE_APPEND);
}catch (PDOException $e) {
    $logMessage = "Ошибка крона " . $e->getMessage();
    file_put_contents('/var/log/errors.log', $logMessage . "\n", FILE_APPEND);
}