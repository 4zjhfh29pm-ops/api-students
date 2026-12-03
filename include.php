<?php
header('Content-Type: application/json');

$passw = require_once __DIR__ . '/pass.php';

try {
    $dbh = new PDO('mysql:host=localhost;dbname=students', $passw['db_user'], $passw['db_pass']);
} catch (Exception $exception) {
    $log_message = "Ошибка подключения БД " . $exception->getMessage();
    file_put_contents('/var/log/errors.log', $log_message, FILE_APPEND);
    http_response_code(500);
    echo json_encode(['error' => 'Ошибка сервера']);
    exit;
}
function sendSuccess ($data = null) {
    http_response_code(200);
    echo json_encode(['success' => true, 'message' => null, 'data' => $data]);
    exit;
}

function sendFailure ($message, $code = 400) {
    http_response_code($code);
    echo json_encode(['success' => false, 'message' => $message]);
    exit;
}

function getPostParam ($key, $default = null) {
    return $_POST[$key] ?? $default;
}

function getGetParam ($key, $default = null) {
    return $_GET[$key] ?? $default;
}
