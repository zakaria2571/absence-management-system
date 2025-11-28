<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

$student_id = $_POST['student_id'] ?? '';
$course_id = $_POST['course_id'] ?? '';
$groupe = $_POST['groupe'] ?? '';
$opened_by = $_POST['opened_by'] ?? '';

if(empty($student_id) || empty($course_id) || empty($groupe) || empty($opened_by)){
    echo json_encode(['status'=>'error','message'=>'Missing required fields: student_id, course_id, groupe, opened_by']);
    exit;
}

try {
    $conn = getDBConnection();
    
    // Check if student exists
    $checkStmt = $conn->prepare("SELECT student_id FROM students WHERE student_id = ?");
    $checkStmt->bind_param("s", $student_id);
    $checkStmt->execute();
    $checkStmt->store_result();
    
    if($checkStmt->num_rows === 0){
        echo json_encode(['status'=>'error','message'=>'Student ID not found']);
        exit;
    }
    
    $date = date('Y-m-d');
    $status = 'open';
    
    // Insert session into database
    $stmt = $conn->prepare("INSERT INTO attendance_sessions (student_id, course_id, groupe, date, opened_by, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssisss", $student_id, $course_id, $groupe, $date, $opened_by, $status);
    
    if($stmt->execute()){
        echo json_encode([
            'status'=>'success',
            'message'=>'Session created successfully',
            'student_id'=>$student_id,
            'course_id'=>$course_id,
            'groupe'=>$groupe,
            'date'=>$date,
            'opened_by'=>$opened_by
        ]);
    } else {
        echo json_encode(['status'=>'error','message'=>'Error creating session: '.$stmt->error]);
    }
    
    $stmt->close();
    $checkStmt->close();
    $conn->close();
} catch(Exception $e){
    echo json_encode(['status'=>'error','message'=>'Database error: '.$e->getMessage()]);
}
?>
