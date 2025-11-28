<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

$student_id = $_POST['student-id'] ?? '';
$name = $_POST['name'] ?? '';
$groupe = $_POST['groupe'] ?? '';
$email = $_POST['email'] ?? '';

if(empty($student_id) || empty($name) || empty($groupe)){
    echo json_encode(['status'=>'error','message'=>'Missing required fields']);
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
    
    // Update student in database
    $stmt = $conn->prepare("UPDATE students SET name = ?, email = ?, groupe = ? WHERE student_id = ?");
    $stmt->bind_param("ssii", $name, $email, $groupe, $student_id);
    
    if($stmt->execute()){
        // Update in students.json too
        $studentsFile = 'students.json';
        $students = file_exists($studentsFile) ? json_decode(file_get_contents($studentsFile), true) : [];
        
        foreach($students as &$s){
            if($s['student-id'] == $student_id){
                $s['name'] = $name;
                $s['email'] = $email;
                $s['groupe'] = intval($groupe);
                break;
            }
        }
        
        file_put_contents($studentsFile, json_encode($students, JSON_PRETTY_PRINT));
        
        echo json_encode(['status'=>'success','message'=>'Student updated successfully']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Error updating student: '.$stmt->error]);
    }
    
    $stmt->close();
    $checkStmt->close();
    $conn->close();
} catch(Exception $e){
    echo json_encode(['status'=>'error','message'=>'Database error: '.$e->getMessage()]);
}
?>
