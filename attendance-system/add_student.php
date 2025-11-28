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

// Check if student_id already exists in students.json
$studentsFile = 'students.json';
$students = file_exists($studentsFile) ? json_decode(file_get_contents($studentsFile), true) : [];

$idExists = false;
foreach($students as $s){
    if($s['student-id'] == $student_id){
        $idExists = true;
        break;
    }
}

if($idExists){
    echo json_encode(['status'=>'error','message'=>'Student already exists']);
    exit;
}

// Add to students.json
$student = [
    "student-id" => $student_id,
    "name" => $name,
    "groupe" => intval($groupe),
    "email" => $email,
    "absences" => 0,
    "sessions" => array_fill(0,6,"✓"),
    "participation" => array_fill(0,6,"✗")
];

$students[] = $student;
file_put_contents($studentsFile, json_encode($students, JSON_PRETTY_PRINT));

// Then save to database
try {
    $conn = getDBConnection();
    
    // Check if student_id already exists in database
    $checkStmt = $conn->prepare("SELECT student_id FROM students WHERE student_id = ?");
    $checkStmt->bind_param("s", $student_id);
    $checkStmt->execute();
    $checkStmt->store_result();
    
    if($checkStmt->num_rows > 0){
        echo json_encode(['status'=>'error','message'=>'Student ID already exists in database']);
        exit;
    }
    
    // Insert new student into database
    $stmt = $conn->prepare("INSERT INTO students (student_id, name, email, groupe) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $student_id, $name, $email, $groupe);
    
    if($stmt->execute()){
        echo json_encode(['status'=>'success','message'=>'Student added successfully']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Error adding student: '.$stmt->error]);
    }
    
    $stmt->close();
    $checkStmt->close();
    $conn->close();
} catch(Exception $e){
    echo json_encode(['status'=>'error','message'=>'Database error: '.$e->getMessage()]);
}
?>
