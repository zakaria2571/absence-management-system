<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

try {
    $conn = getDBConnection();
    
    $result = $conn->query("SELECT * FROM attendance_sessions ORDER BY date DESC");
    $sessions = [];
    
    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            $sessions[] = $row;
        }
    }
    
    echo json_encode(['status'=>'success','data'=>$sessions]);
    
    $conn->close();
} catch(Exception $e){
    echo json_encode(['status'=>'error','message'=>'Database error: '.$e->getMessage()]);
}
?>
