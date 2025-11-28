<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

$student_id = $_POST['student-id'] ?? '';

if(empty($student_id)){
    echo json_encode(['status'=>'error','message'=>'Student ID required']);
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
        echo json_encode(['status'=>'error','message'=>'Student not found']);
        exit;
    }
    
    // Delete from database
    $stmt = $conn->prepare("DELETE FROM students WHERE student_id = ?");
    $stmt->bind_param("s", $student_id);
    
    if($stmt->execute()){
        // Delete from students.json too
        $studentsFile = 'students.json';
        $students = file_exists($studentsFile) ? json_decode(file_get_contents($studentsFile), true) : [];
        
        $students = array_filter($students, function($s) use ($student_id){
            return $s['student-id'] != $student_id;
        });
        
        file_put_contents($studentsFile, json_encode(array_values($students), JSON_PRETTY_PRINT));
        
        echo json_encode(['status'=>'success','message'=>'Student deleted successfully']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Error deleting student: '.$stmt->error]);
    }
    
    $stmt->close();
    $checkStmt->close();
    $conn->close();
} catch(Exception $e){
    echo json_encode(['status'=>'error','message'=>'Database error: '.$e->getMessage()]);
}
?>
