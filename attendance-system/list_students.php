<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

try {
    $conn = getDBConnection();
    
    $result = $conn->query("SELECT * FROM students ORDER BY student_id");
    $students = [];
    
    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            $students[] = $row;
        }
    }
    
    echo json_encode(['status'=>'success','data'=>$students]);
    
    $conn->close();
} catch(Exception $e){
    echo json_encode(['status'=>'error','message'=>'Database error: '.$e->getMessage()]);
}
?>
