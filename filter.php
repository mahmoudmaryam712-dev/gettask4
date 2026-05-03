<?php

require "connection.php";

$userId = $_GET['user_id'];
$priority = $_GET['priority'] ;

$sql = (" SELECT t.* FROM task t JOIN project p ON t. project_id = p.project_id
 WHERE p.user_id = :user_id
  AND t.priority = :priority AND t.archived = 0");
    
 $stmt = $connection->prepare($sql);
 $stmt -> execute([':user_id' =>$userId , ':priority' => $priority]);
 
 $tasks = $stmt -> fetchALL(PDO::FETCH_ASSOC);

 foreach ($tasks as $task ){
    echo $task['name'] . " -" . $task ['status'] . "\n";
 }

?>