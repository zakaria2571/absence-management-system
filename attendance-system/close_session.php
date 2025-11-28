<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

$student_id = $_POST['student_id'] ?? '';
$course_id = $_POST['course_id'] ?? '';
$date = $_POST['date'] ?? '';

if(empty($student_id) || empty($course_id) || empty($date)){
    echo json_encode(['status'=>'error','message'=>'Missing required fields: student_id, course_id, date']);
    exit;
}

try {
    $conn = getDBConnection();
    
    // Check if session exists
    $checkStmt = $conn->prepare("SELECT student_id FROM attendance_sessions WHERE student_id = ? AND course_id = ? AND date = ?");
    $checkStmt->bind_param("sss", $student_id, $course_id, $date);
    $checkStmt->execute();
    $checkStmt->store_result();
    
    if($checkStmt->num_rows === 0){
        echo json_encode(['status'=>'error','message'=>'Session not found']);
        exit;
    }
    
    // Update session status to closed
    $stmt = $conn->prepare("UPDATE attendance_sessions SET status = 'closed' WHERE student_id = ? AND course_id = ? AND date = ?");
    $stmt->bind_param("sss", $student_id, $course_id, $date);
    
    if($stmt->execute()){
        echo json_encode(['status'=>'success','message'=>'Session closed successfully']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Error closing session: '.$stmt->error]);
    }
    
    $stmt->close();
    $checkStmt->close();
    $conn->close();
} catch(Exception $e){
    echo json_encode(['status'=>'error','message'=>'Database error: '.$e->getMessage()]);
}
?>
