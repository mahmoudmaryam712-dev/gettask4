<?php

require "connection.php";

//INSERT PROJECT

$projectName = "MY first project ";
$user_Id = 1;

$insert = $connection->prepare("INSERT INTO project (name, user_id )  VALUES ('$name' , '$user_id')");
$query-> execute([':name' => $projectName , ':user_id'=> $user_Id]);
$projectId = $connection-> lastInsertId();


//INSERT TASK


$insert =$connection->prepare("INSERT INTO task (name , description , start_date , end_date , priority , category , status , project_id )
 VALUES ('$name ', '$desc' , '$start ', '$end ', '$priority' ,' $category' , '$status' , '$project_id')");

$query->execute([
    '$name' => "Fix login bug",
    '$desc'=> "User cant log in ",
    '$start'=> "5/5/2025",
    '$end'=> "5/6/2025",
    '$priority' =>"High",
    '$category'=>"Bug",
    '$status'=>"TO Do",
    '$project_id'=> $projectId
]) ;

echo "Project and Task inserted Successfully!";

?>
 