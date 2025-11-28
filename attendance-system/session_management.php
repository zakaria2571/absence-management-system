<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Session Management</title>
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
.btn{padding:8px 12px;font-size:13px;border-radius:4px;border:none;cursor:pointer;background:#16a34a;color:white;font-weight:600;margin:4px 4px 4px 0;transition:0.2s;}
.btn:hover{background:#15803d;}
.btn-danger{background:#dc2626;}
.btn-danger:hover{background:#b91c1c;}
.form-group{margin-bottom:12px;}
.form-group label{display:block;margin-bottom:4px;font-weight:600;color:#333;}
.form-group input, .form-group select{width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;font-size:14px;box-sizing:border-box;}
.form-group input:focus, .form-group select:focus{outline:none;border-color:#16a34a;box-shadow:0 0 4px #16a34a;}
.msg{padding:12px;border-radius:4px;margin-bottom:12px;display:none;}
.msg-success{background:#dcfce7;color:#166534;display:block;}
.msg-error{background:#fee2e2;color:#991b1b;display:block;}
.loading{text-align:center;padding:20px;color:#666;}
.status-badge{padding:4px 8px;border-radius:4px;font-size:12px;font-weight:bold;}
.status-open{background:#dcfce7;color:#166534;}
.status-closed{background:#f3f4f6;color:#374151;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
@media(max-width:600px){.form-row{grid-template-columns:1fr;}}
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
    <a href="manage_students.php">Manage Students</a>
    <a href="session_management.php" class="active">Sessions</a>
    <a href="reports.php">Reports</a>
    <a href="logout.php">Logout</a>
  </nav>
</div>
</header>

<main class="container">

<!-- Create Session Section -->
<section class="card" style="margin-top:60px;">
<h3>Create New Session</h3>

<div id="createMessage" class="msg"></div>

<div class="form-row">
  <div class="form-group">
    <label>Student</label>
    <select id="studentId">
      <option value="">-- Select Student --</option>
    </select>
  </div>
  
  <div class="form-group">
    <label>Course ID</label>
    <input type="text" id="courseId" placeholder="e.g., C001">
  </div>
</div>

<div class="form-row">
  <div class="form-group">
    <label>Group</label>
    <input type="number" id="groupId" placeholder="e.g., 1" min="1">
  </div>
  
  <div class="form-group">
    <label>Professor ID / Name</label>
    <input type="text" id="professorId" placeholder="e.g., Prof. Ahmed">
  </div>
</div>

<button class="btn" onclick="createSession()">Create Session</button>

</section>

<!-- Active Sessions Section -->
<section class="card">
<h3>Active Sessions</h3>

<div id="sessionsContainer">
  <div class="loading">Loading sessions...</div>
</div>

</section>

<script>
let sessions = [];
let students = [];

// Load students for dropdown
function loadStudents(){
  $.ajax({
    url: 'list_students.php',
    method: 'GET',
    dataType: 'json',
    success: function(res){
      if(res.status === 'success'){
        students = res.data;
        let html = '<option value="">-- Select Student --</option>';
        students.forEach(s => {
          html += '<option value="' + s.student_id + '">' + s.student_id + ' - ' + s.name + '</option>';
        });
        $('#studentId').html(html);
      }
    }
  });
}

// Load sessions from database
function loadSessions(){
  $.ajax({
    url: 'get_sessions.php',
    method: 'GET',
    dataType: 'json',
    success: function(res){
      if(res.status === 'success'){
        sessions = res.data;
        renderSessions();
      }
    },
    error: function(){
      $('#sessionsContainer').html('<div class="loading">Error loading sessions</div>');
    }
  });
}

// Render sessions table
function renderSessions(){
  if(sessions.length === 0){
    $('#sessionsContainer').html('<div class="loading">No sessions found</div>');
    return;
  }
  
  let html = '<div class="table-wrap"><table><thead><tr><th>Student ID</th><th>Student Name</th><th>Course</th><th>Group</th><th>Date</th><th>Opened By</th><th>Status</th><th>Actions</th></tr></thead><tbody>';
  
  sessions.forEach(s => {
    const statusClass = s.status === 'open' ? 'status-open' : 'status-closed';
    const studentName = students.find(st => st.student_id === s.student_id)?.name || '-';
    html += '<tr>';
    html += '<td><code style="background:#f3f4f6;padding:2px 4px;border-radius:2px;">' + s.student_id + '</code></td>';
    html += '<td>' + studentName + '</td>';
    html += '<td>' + s.course_id + '</td>';
    html += '<td>' + s.groupe + '</td>';
    html += '<td>' + s.date + '</td>';
    html += '<td>' + s.opened_by + '</td>';
    html += '<td><span class="status-badge ' + statusClass + '">' + s.status.toUpperCase() + '</span></td>';
    html += '<td>';
    if(s.status === 'open'){
      html += '<button class="btn btn-danger" onclick="closeSession(\'' + s.student_id + '\', \'' + s.course_id + '\', \'' + s.date + '\')">Close</button>';
    }
    html += '</td>';
    html += '</tr>';
  });
  
  html += '</tbody></table></div>';
  $('#sessionsContainer').html(html);
}

// Create new session
function createSession(){
  const studentId = $('#studentId').val();
  const courseId = $('#courseId').val();
  const groupId = $('#groupId').val();
  const professorId = $('#professorId').val();
  
  if(!studentId || !courseId || !groupId || !professorId){
    showCreateMessage('Please fill all fields', 'error');
    return;
  }
  
  $.ajax({
    url: 'create_session.php',
    method: 'POST',
    data: {
      'student_id': studentId,
      'course_id': courseId,
      'groupe': groupId,
      'opened_by': professorId
    },
    dataType: 'json',
    success: function(res){
      if(res.status === 'success'){
        showCreateMessage('Session created successfully!', 'success');
        $('#studentId').val('');
        $('#courseId').val('');
        $('#groupId').val('');
        $('#professorId').val('');
        setTimeout(() => loadSessions(), 1000);
      } else {
        showCreateMessage(res.message || 'Error creating session', 'error');
      }
    },
    error: function(){
      showCreateMessage('Error creating session', 'error');
    }
  });
}

// Close session
function closeSession(studentId, courseId, date){
  if(!confirm('Are you sure you want to close this session?')) return;
  
  $.ajax({
    url: 'close_session.php',
    method: 'POST',
    data: {
      'student_id': studentId,
      'course_id': courseId,
      'date': date
    },
    dataType: 'json',
    success: function(res){
      if(res.status === 'success'){
        showCreateMessage('Session closed successfully', 'success');
        loadSessions();
      } else {
        showCreateMessage(res.message || 'Error closing session', 'error');
      }
    },
    error: function(){
      showCreateMessage('Error closing session', 'error');
    }
  });
}

// Show message
function showCreateMessage(msg, type){
  $('#createMessage').html(msg).removeClass('msg-success msg-error').addClass('msg-' + type);
  setTimeout(() => {
    $('#createMessage').removeClass('msg-success msg-error');
  }, 5000);
}

// Load students and sessions on page load
loadStudents();
loadSessions();
</script>

</main>
</body>
</html>
