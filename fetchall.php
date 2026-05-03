<?php

require "connection.php";

$userId = 1;

$sql = ("SELECT 
p.project_id , p.name AS project_name ,
t.task_id ,t.name AS task_name , t,priority ,
t.category , t.status , t.start_date , t.end_date

FROM project p 
LEFT JOIN task t ON p.project_id =t.project_id
WHERE p. user_id = :userId
ORDER BY p. project_id  ");

$stmt = $connection->prepare($sql);
$stmt->execute ([':user_id ' => $userId]); 
$row = $stmt ->fetchAll(PDO::FETCH_ASSOC);

foreach ($rows as $row ){
    echo "Project:" . $row ['project_name'] . "\n";
    echo "Task:" . $row ['task_name'] . "|" . $row ['priority'] . "|" . $row [' status'] . "\n";
}


?>