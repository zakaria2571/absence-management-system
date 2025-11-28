<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Manage Students</title>
<link rel="stylesheet" href="css/style.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
body{font-family:Arial,sans-serif;background:#f0fff0;margin:0;padding:0;}
.container{max-width:1200px;margin:0 auto;padding:16px;}
.header{background:#16a34a;color:white;padding:12px 16px;display:flex;justify-content:space-between;align-items:center;}
.header .logo{font-weight:bold;font-size:20px;margin-right:10px;}
.header h1{margin:0;font-size:20px;}
.nav a{color:white;text-decoration:none;margin-left:16px;font-weight:600;}
.nav a.active{text-decoration:underline;}
.card{padding:16px;border:1px solid #ddd;border-radius:10px;margin-bottom:20px;background:white;box-shadow:0 2px 6px rgba(0,0,0,0.05);}
.table-wrap{overflow-x:auto;}
table{width:100%;border-collapse:collapse;margin-top:12px;}
th,td{border:1px solid #ddd;padding:8px 12px;text-align:left;}
th{background:#d1fae5;font-weight:600;}
tr:hover{}
.btn{padding:8px 12px;font-size:13px;border-radius:4px;border:none;cursor:pointer;background:#16a34a;color:white;font-weight:600;margin:2px;transition:0.2s;}
.btn:hover{background:#15803d;}
.btn-danger{background:#dc2626;}
.btn-danger:hover{background:#b91c1c;}
.btn-edit{background:#2563eb;}
.btn-edit:hover{background:#1d4ed8;}
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;}
.modal.show{display:flex;}
.modal-content{background:white;padding:24px;border-radius:10px;max-width:500px;width:90%;box-shadow:0 10px 40px rgba(0,0,0,0.2);}
.modal-header{font-size:20px;font-weight:bold;margin-bottom:16px;color:#16a34a;}
.form-group{margin-bottom:12px;}
.form-group label{display:block;margin-bottom:4px;font-weight:600;color:#333;}
.form-group input{width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;font-size:14px;box-sizing:border-box;}
.form-group input:focus{outline:none;border-color:#16a34a;box-shadow:0 0 4px #16a34a;}
.modal-buttons{display:flex;gap:8px;margin-top:16px;}
.msg{padding:12px;border-radius:4px;margin-bottom:12px;display:none;}
.msg-success{background:#dcfce7;color:#166534;display:block;}
.msg-error{background:#fee2e2;color:#991b1b;display:block;}
.loading{text-align:center;padding:20px;color:#666;}
</style>
</head>
<body>

<header class="header">
<div class="container">
  <a class="brand" href="index.php" style="display:flex;align-items:center;text-decoration:none;color:inherit;">
    <div class="logo">SA</div>
    <h1>Attendance</h1>
  </a>
  <nav class="nav">
    <a href="index.php">Home</a>
    <a href="attendance.php">Attendance</a>
    <a href="add_presence.php">Add Presence</a>
    <a href="manage_students.php" class="active">Manage Students</a>
    <a href="session_management.php">Sessions</a>
    <a href="reports.php">Reports</a>
    <a href="logout.php">Logout</a>
  </nav>
</div>
</header>

<main class="container">

<section class="card">
<h3>Manage Students</h3>

<div id="message" class="msg"></div>

<div class="table-wrap" id="tableContainer">
  <div class="loading">Loading students...</div>
</div>

</section>

<!-- Edit Modal -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">Edit Student</div>
    <div id="editMessage" class="msg"></div>
    
    <div class="form-group">
      <label>Student ID</label>
      <input type="text" id="editStudentId" readonly style="background:#f0f0f0;cursor:not-allowed;">
    </div>
    
    <div class="form-group">
      <label>Name</label>
      <input type="text" id="editName">
    </div>
    
    <div class="form-group">
      <label>Email</label>
      <input type="email" id="editEmail">
    </div>
    
    <div class="form-group">
      <label>Groupe</label>
      <input type="number" id="editGroupe" min="1">
    </div>
    
    <div class="modal-buttons">
      <button class="btn" onclick="saveStudent()">Save</button>
      <button class="btn btn-danger" onclick="closeModal()">Cancel</button>
    </div>
  </div>
</div>

<script>
let students = [];

// Load all students
function loadStudents(){
  $.ajax({
    url: 'list_students.php',
    method: 'GET',
    dataType: 'json',
    success: function(res){
      if(res.status === 'success'){
        students = res.data;
        renderTable();
      }
    },
    error: function(){
      $('#tableContainer').html('<div class="loading">Error loading students</div>');
    }
  });
}

// Render table
function renderTable(){
  if(students.length === 0){
    $('#tableContainer').html('<div class="loading">No students found</div>');
    return;
  }
  
  let html = '<table><thead><tr><th>Student ID</th><th>Name</th><th>Email</th><th>Groupe</th><th>Actions</th></tr></thead><tbody>';
  
  students.forEach(s => {
    html += '<tr>';
    html += '<td>' + s.student_id + '</td>';
    html += '<td>' + s.name + '</td>';
    html += '<td>' + (s.email || '-') + '</td>';
    html += '<td>' + s.groupe + '</td>';
    html += '<td>';
    html += '<button class="btn btn-edit" onclick="editStudent(\'' + s.student_id + '\')">Edit</button>';
    html += '<button class="btn btn-danger" onclick="deleteStudent(\'' + s.student_id + '\')">Delete</button>';
    html += '</td>';
    html += '</tr>';
  });
  
  html += '</tbody></table>';
  $('#tableContainer').html(html);
}

// Open edit modal
function editStudent(studentId){
  const student = students.find(s => s.student_id === studentId);
  if(!student) return;
  
  $('#editStudentId').val(student.student_id);
  $('#editName').val(student.name);
  $('#editEmail').val(student.email || '');
  $('#editGroupe').val(student.groupe);
  $('#editMessage').html('').removeClass('msg-success msg-error');
  $('#editModal').addClass('show');
}

// Close modal
function closeModal(){
  $('#editModal').removeClass('show');
  $('#editMessage').html('').removeClass('msg-success msg-error');
}

// Save student
function saveStudent(){
  const studentId = $('#editStudentId').val();
  const name = $('#editName').val();
  const email = $('#editEmail').val();
  const groupe = $('#editGroupe').val();
  
  if(!name || !groupe){
    showEditMessage('Name and Groupe are required', 'error');
    return;
  }
  
  $.ajax({
    url: 'update_student.php',
    method: 'POST',
    data: {
      'student-id': studentId,
      'name': name,
      'email': email,
      'groupe': groupe
    },
    dataType: 'json',
    success: function(res){
      if(res.status === 'success'){
        showEditMessage('Student updated successfully', 'success');
        setTimeout(() => {
          closeModal();
          loadStudents();
        }, 1000);
      } else {
        showEditMessage(res.message || 'Error updating student', 'error');
      }
    },
    error: function(){
      showEditMessage('Error updating student', 'error');
    }
  });
}

// Delete student
function deleteStudent(studentId){
  if(!confirm('Are you sure you want to delete this student?')) return;
  
  $.ajax({
    url: 'delete_student.php',
    method: 'POST',
    data: {'student-id': studentId},
    dataType: 'json',
    success: function(res){
      if(res.status === 'success'){
        showMessage('Student deleted successfully', 'success');
        loadStudents();
      } else {
        showMessage(res.message || 'Error deleting student', 'error');
      }
    },
    error: function(){
      showMessage('Error deleting student', 'error');
    }
  });
}

// Show messages
function showMessage(msg, type){
  $('#message').html(msg).removeClass('msg-success msg-error').addClass('msg-' + type);
  setTimeout(() => {
    $('#message').removeClass('msg-success msg-error');
  }, 5000);
}

function showEditMessage(msg, type){
  $('#editMessage').html(msg).removeClass('msg-success msg-error').addClass('msg-' + type);
}

// Close modal on outside click
$(document).click(function(e){
  if($(e.target).is('#editModal')){
    closeModal();
  }
});

// Load students on page load
loadStudents();
</script>

</main>
</body>
</html>
