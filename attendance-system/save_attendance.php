<?php
header('Content-Type: application/json');

$student_id = $_POST['student-id'] ?? '';
$sessions = $_POST['sessions'] ?? [];
$participation = $_POST['participation'] ?? [];

if(empty($student_id)){
    echo json_encode(['status'=>'error','message'=>'Student ID required']);
    exit;
}

// Load students.json
$studentsFile = 'students.json';
$students = file_exists($studentsFile) ? json_decode(file_get_contents($studentsFile), true) : [];

// Find and update the student
$found = false;
foreach($students as &$s){
    if($s['student-id'] == $student_id){
        $s['sessions'] = $sessions;
        $s['participation'] = $participation;
        $found = true;
        break;
    }
}

if(!$found){
    echo json_encode(['status'=>'error','message'=>'Student not found']);
    exit;
}

// Save back to students.json
if(file_put_contents($studentsFile, json_encode($students, JSON_PRETTY_PRINT))){
    echo json_encode(['status'=>'success','message'=>'Attendance updated']);
} else {
    echo json_encode(['status'=>'error','message'=>'Error saving attendance']);
}
?>
