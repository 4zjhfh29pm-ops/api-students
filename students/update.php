<?php
require_once __DIR__ . '/../include.php';
if ($_SERVER['REQUEST_METHOD'] === "POST"){
    $id =$_POST['id'] ?? null;
    $name = $_POST['name'] ?? null;
    if (empty($id) || empty($name)){
        http_response_code(400);
        echo json_encode(['error' => 'Не передан ID или имя']);
        exit;
    }try{
        $stmtcheck = $dbh->prepare("SELECT id FROM students WHERE id = ? AND deleted =0");
        $stmtcheck->execute([$id]);
        if ($stmtcheck->rowCount()===0){
            http_response_code(404);
            echo json_encode(['error' => 'Студент не найден']);
            exit;
        }
        $stmtname = $dbh->prepare("UPDATE students SET name=? WHERE id =?");
        $stmtname->execute([$name, $id]);
        if (isset($_POST['group_id'])){
            $groupId=$_POST['group_id'];
            $stmtdel = $dbh->prepare("DELETE FROM students_groups WHERE stud_id =?");
            $stmtdel->execute([$id]);
            if (!empty($groupId)){
                $stmtgroup = $dbh->prepare("INSERT INTO students_groups (stud_id, group_id) VALUES (?, ?)");
                $stmtgroup->execute([$id, $groupId]);
            }
        }
        http_response_code(200);
        echo json_encode(['success' => 'Данные обновлены']);
        exit;
    }catch (PDOException $e) {
        $log_message = "Ошибка обновления студента " . $e->getMessage();
        file_put_contents('/var/log/errors.log', $log_message . "\n", FILE_APPEND);
        http_response_code(500);
        echo json_encode(['error' => 'Ошибка сервера']);
        exit;
    }
}else{
    http_response_code(405);
    echo json_encode(['error'=>'Некорректный запрос']);
    exit;
}