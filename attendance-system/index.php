<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Home — Attendance System</title>
<link rel="stylesheet" href="css/style.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
body{font-family:Arial,sans-serif;background:#f0fff0;margin:0;padding:0;}
.container{max-width:800px;margin:0 auto;padding:16px;}
.header{background:#16a34a;color:white;padding:12px 16px;display:flex;justify-content:space-between;align-items:center;}
.header .logo{font-weight:bold;font-size:20px;margin-right:10px;}
.header h1{margin:0;font-size:20px;}
.nav a{color:white;text-decoration:none;margin-left:16px;font-weight:600;}
.nav a.active{text-decoration:underline;}
.card{padding:16px;border:1px solid #ddd;border-radius:10px;margin-top:20px;background:white;box-shadow:0 2px 6px rgba(0,0,0,0.05);}
.form-group{margin-bottom:12px;}
.form-group label{display:block;font-weight:600;margin-bottom:4px;color:#333;}
.form-group input{width:100%;padding:10px;border:1px solid #ccc;border-radius:6px;font-size:14px;box-sizing:border-box;}
.form-group input:focus{outline:none;border-color:#16a34a;box-shadow:0 0 4px #16a34a;}
button{width:100%;padding:10px;margin-top:6px;background:#16a34a;color:white;font-size:16px;cursor:pointer;transition:.2s;border:none;border-radius:6px;}
button:hover{background:#15803d;}
#errorMsg{color:#b91c1c;font-weight:600;margin-bottom:8px;}
#successMsg{color:#0f5132;font-weight:600;margin-bottom:8px;}
</style>
</head>
<body>

<header class="header">
  <div class="container">
    <a class="brand" href="#"><div class="logo">SA</div><h1>Attendance</h1></a>
        <nav class="nav">
            <a href="index.php" class="active">Home</a>
            <a href="attendance.php">Attendance</a>
            <a href="add_presence.php">Add Presence</a>
            <a href="manage_students.php">Manage Students</a>
            <a href="session_management.php">Sessions</a>
            <a href="reports.php">Reports</a>
            <a href="logout.php">Logout</a>
        </nav>
  </div>
</header>

<main class="container">

<section class="card" style="margin-top:60px;">
  <h2>Add New Student</h2>
  <div id="errorMsg"></div>
  <div id="successMsg"></div>
  <form id="studentForm" novalidate>
      <div class="form-group">
        <label>Student ID</label>
        <input type="text" name="student-id" required>
      </div>

      <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" required>
      </div>

      <div class="form-group">
        <label>Email (optional)</label>
        <input type="email" name="email">
      </div>

      <div class="form-group">
        <label>Groupe</label>
        <input type="number" name="groupe" required min="1">
      </div>

      <button type="submit">➕ Add Student</button>
  </form>
</section>

<script>
$("#studentForm").on("submit", function(e){
    e.preventDefault();
    $("#errorMsg").text('');
    $("#successMsg").text('');

    // Get form values
    const studentId = $("input[name='student-id']").val().trim();
    const name = $("input[name='name']").val().trim();
    const groupe = $("input[name='groupe']").val().trim();
    const email = $("input[name='email']").val().trim();

    // Validation Rules
    let isValid = true;
    let errorMessage = '';

    // Student ID: Must contain only numbers (0-9)
    if (!studentId || !/^[0-9]+$/.test(studentId)) {
        isValid = false;
        errorMessage = 'Student ID must contain only numbers (0-9)';
    }
    // Name: Must contain only letters (A-Z, a-z) and spaces
    else if (!name || !/^[A-Za-z\s]+$/.test(name)) {
        isValid = false;
        errorMessage = 'Name must contain only letters (A-Z, a-z)';
    }
    // Groupe: Must be a positive number
    else if (!groupe || isNaN(groupe) || parseInt(groupe) < 1) {
        isValid = false;
        errorMessage = 'Groupe must be a positive number';
    }
    // Email: Must be valid email format (optional field)
    else if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        isValid = false;
        errorMessage = 'Please enter a valid email address';
    }

    if (!isValid) {
        $("#errorMsg").text(errorMessage);
        return;
    }

    const data = $(this).serialize();

    $.ajax({
        url: "add_student.php",
        type: "POST",
        data: data,
        success: function(res){
            let r = typeof res === "string" ? JSON.parse(res) : res;
            if(r.status === "success"){
                $("#successMsg").text(r.message);
                $("#studentForm")[0].reset();
            } else {
                $("#errorMsg").text(r.message);
            }
        },
        error: function(){
            $("#errorMsg").text("AJAX error: Not Found");
        }
    });
});
</script>

</main>
</body>
</html>
