<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Attendance — List</title>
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
th,td{border:1px solid #ddd;padding:6px 8px;text-align:center;}
th{background:#d1fae5;}
.att-btn{padding:4px 6px;font-size:14px;border-radius:4px;border:none;cursor:pointer;background:#16a34a;color:white;transition:0.2s;}
.att-btn:hover{background:#15803d;}
.highlight{background-color:#065f46 !important;color:white !important;}
tr.hovered{background-color:#d1fae5 !important;}
#reportSection{margin-top:20px;padding:16px;border:1px solid #ddd;border-radius:10px;background:#f0fff0;display:none;}
.report-box{display:flex;gap:20px;margin-bottom:20px;flex-wrap:wrap;}
.report-item{background:white;padding:12px 16px;border-radius:8px;border:1px solid #ddd;flex:1;text-align:center;font-weight:600;}
.chart-container{display:flex;gap:35px;justify-content:center;align-items:flex-end;height:300px;margin-top:20px;padding-bottom:20px;}
.bar{width:80px;border-radius:6px 6px 0 0;display:flex;justify-content:center;align-items:flex-end;color:white;font-size:16px;font-weight:bold;transition:height 0.5s ease, background 0.5s ease;}
.bar.present{background:#16a34a;}
.bar.participated{background:#15803d;}
.bar.total{background:#6b7280;}
#searchName{padding:6px 8px;width:250px;margin-bottom:12px;}

/* Button styles */
.btn {
  padding: 8px 16px;
  font-size: 14px;
  border-radius: 4px;
  border: none;
  cursor: pointer;
  background: #16a34a;
  color: white;
  font-weight: 600;
  margin: 4px;
  transition: 0.2s;
}
.btn:hover {
  background: #15803d;
}
.btn-cancel {
  background: #6b7280;
}
.btn-cancel:hover {
  background: #4b5563;
}
.button-group {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 12px;
}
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
    <a href="attendance.php" class="active">Attendance</a>
    <a href="add_presence.php">Add Presence</a>
    <a href="manage_students.php">Manage Students</a>
    <a href="session_management.php">Sessions</a>
    <a href="reports.php">Reports</a>
    <a href="logout.php">Logout</a>
  </nav>
</div>
</header>

<main class="container">

<!-- Attendance Table -->
<section class="card">
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap;gap:10px">
<h3>Student Attendance</h3>
</div>

<div>
<label for="searchName" style="margin-right:8px;font-weight:600;">Search by Name:</label>
<input type="text" id="searchName" placeholder="Type first or last name...">
</div>

<div class="button-group">
  <button id="highlightBtn" class="btn">Highlight Excellent Students</button>
  <button id="resetBtn" class="btn btn-cancel">Reset Colors</button>
  <button id="sortAbsBtn" class="btn">Sort by Absences (Ascending)</button>
  <button id="sortPartBtn" class="btn">Sort by Participation (Descending)</button>
  <button id="showReportBtn" class="btn">Show Report</button>
</div>

<div class="table-wrap">
<table id="studentsTable">
<thead>
<tr>
<th rowspan="2">Student ID</th><th rowspan="2">Name</th><th rowspan="2">Groupe</th>
<th colspan="6">Sessions</th>
<th colspan="6">Participation</th>
<th rowspan="2">Message</th>
</tr>
<tr><th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th>
<th>P1</th><th>P2</th><th>P3</th><th>P4</th><th>P5</th><th>P6</th></tr>
</thead>
<tbody></tbody>
</table>
</div>
</section>

<!-- Report -->
<section id="reportSection" class="card">
<h3>Attendance Report</h3>
<div class="report-box">
<div class="report-item">Total Students: <span id="reportTotal">0</span></div>
<div class="report-item">Present: <span id="reportPresent">0</span></div>
<div class="report-item">Participated: <span id="reportPart">0</span></div>
</div>
<div class="chart-container">
<div class="bar total" id="barTotal">0</div>
<div class="bar present" id="barPresent">0</div>
<div class="bar participated" id="barPart">0</div>
</div>
</section>

<script>
// ------------------- Students -------------------
let students = [];

// Load students from JSON file
function loadStudents() {
    $.ajax({
        url: 'students.json?t=' + Date.now(), // Add timestamp to bust cache
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            students = data;
            
            // Initialize sessions & participation for any students that don't have them
            students.forEach(s => { 
                if (!s.sessions) {
                    // Generate random absences (0-2) for new students
                    const randomAbsences = Math.floor(Math.random() * 3);
                    s.sessions = randomMarksWithAbsences(randomAbsences);
                }
                if (!s.participation) {
                    s.participation = randomParticipation();
                }
            });
            
            renderStudents();
        },
        error: function() {
            // Fallback to empty array if file doesn't exist
            students = [];
            renderStudents();
        }
    });
}

// Load students initially
loadStudents();

// Reload students every 5 seconds to pick up new additions
setInterval(loadStudents, 5000);

// ------------------- Helpers -------------------
function getRowColor(abs){ if(abs<3)return "#d9fdd3"; if(abs<5)return "#fff8c4"; return "#ffd7d7";}
function getMessage(abs,part){if(abs>=5)return "Excluded – too many absences – You need to participate more"; if(abs>=3)return part>=4?"Warning – attendance low – Keep up your participation":"Warning – attendance low – You need to participate more"; return part>=4?"Good attendance – Excellent participation":"Good attendance – Try to participate more";}
function randomMarksWithAbsences(abs,total=6){ const arr=Array(abs).fill("✗").concat(Array(total-abs).fill("✓")); for(let i=arr.length-1;i>0;i--){ const j=Math.floor(Math.random()*(i+1)); [arr[i],arr[j]]=[arr[j],arr[i]]; } return arr;}
function randomParticipation(total=6){ return Array.from({length:total},()=>Math.random()>0.4?"✓":"✗"); }

// ------------------- Initialize sessions & participation -------------------
students.forEach(s=>{ if(!s.sessions) s.sessions=randomMarksWithAbsences(s.absences||0); if(!s.participation) s.participation=randomParticipation(); });

// ------------------- Render -------------------
function renderStudents(){
  const tbody=$("#studentsTable tbody"); tbody.empty();
  students.forEach(s=>{
    const tr=$("<tr></tr>");
    tr.append("<td>"+s["student-id"]+"</td>");
    tr.append("<td>"+s["name"]+"</td>");
    tr.append("<td>"+s["groupe"]+"</td>");
    s.sessions.forEach(m=>{ const btn=$("<button class='att-btn'>"+m+"</button>"); btn.click(()=>{ btn.text(btn.text()==="✓"?"✗":"✓"); updateMessage(tr,s); updateReport(); }); tr.append($("<td></td>").append(btn)); });
    s.participation.forEach(m=>{ const btn=$("<button class='att-btn'>"+m+"</button>"); btn.click(()=>{ btn.text(btn.text()==="✓"?"✗":"✓"); updateMessage(tr,s); updateReport(); }); tr.append($("<td></td>").append(btn)); });
    const absCount = s.sessions.filter(m=>"✗"===m).length;
    const partCount = s.participation.filter(m=>"✓"===m).length;
    tr.append("<td class='msgCell'>"+getMessage(absCount,partCount)+"</td>");
    tr.css("background-color",getRowColor(absCount));
    tbody.append(tr);
  });
}

// ------------------- Update message -------------------
function updateMessage(tr,s){
  const tds=tr.find("td");
  const sessionCount=tds.slice(3,9).find("button").filter(function(){return $(this).text()==="✗";}).length;
  const partCount=tds.slice(9,15).find("button").filter(function(){return $(this).text()==="✓";}).length;
  tr.find(".msgCell").text(getMessage(sessionCount,partCount));
  tr.css("background-color",getRowColor(sessionCount));
  s.sessions = tds.slice(3,9).map((i,el)=>$(el).find("button").text()).get();
  s.participation = tds.slice(9,15).map((i,el)=>$(el).find("button").text()).get();
  
  // Save to students.json
  saveAttendance(s['student-id'], s.sessions, s.participation);
}

// ------------------- Save attendance to students.json -------------------
function saveAttendance(studentId, sessions, participation){
  $.ajax({
    url: 'save_attendance.php',
    method: 'POST',
    data: {
      'student-id': studentId,
      'sessions': sessions,
      'participation': participation
    },
    dataType: 'json',
    success: function(res){
      // Silently save without showing message
      if(res.status !== 'success'){
        console.log('Error saving attendance: ' + res.message);
      }
    },
    error: function(){
      console.log('Error saving attendance');
    }
  });
}

// ------------------- Hover & Click -------------------
$("#studentsTable tbody").on("mouseenter","tr",function(){ $(this).addClass("hovered"); });
$("#studentsTable tbody").on("mouseleave","tr",function(){ $(this).removeClass("hovered"); const idx=$(this).index(); updateMessage($(this),students[idx]); });
$("#studentsTable tbody").on("click","tr td",function(e){ if($(e.target).is("button")) return; const tds=$(this).closest("tr").find("td"); if($(this).index()>2) return; const fullName=tds.eq(2).text()+" "+tds.eq(1).text(); const absences=tds.slice(3,9).find("button").filter(function(){return $(this).text()==="✗";}).length; alert("Student: "+fullName+"\nAbsences: "+absences); });

// ------------------- Highlight / Reset -------------------
$("#highlightBtn").click(()=>{ $("#studentsTable tbody tr").each(function(){ const tds=$(this).find("td"); const absCount=tds.slice(3,9).find("button").filter(function(){return $(this).text()==="✗";}).length; if(absCount<3) $(this).addClass("highlight"); }); });
$("#resetBtn").click(()=>{ $("#studentsTable tbody tr").removeClass("highlight"); $("#studentsTable tbody tr").each(function(){ const idx=$(this).index(); updateMessage($(this),students[idx]); }); });

// ------------------- Sorting -------------------
$("#sortAbsBtn").click(()=>{ students.sort((a,b)=>a.sessions.filter(m=>"✗"===m).length - b.sessions.filter(m=>"✗"===m).length); renderStudents(); });
$("#sortPartBtn").click(()=>{ students.sort((a,b)=>b.participation.filter(m=>"✓"===m).length - a.participation.filter(m=>"✓"===m).length); renderStudents(); });

// ------------------- Report -------------------
function updateReport(){
  const rows=$("#studentsTable tbody tr");
  let total=rows.length, present=0, participated=0;
  rows.each(function(){ const tds=$(this).find("td"); if(tds.slice(3,9).find("button").filter(function(){return $(this).text()==="✓";}).length>0) present++; if(tds.slice(9,15).find("button").filter(function(){return $(this).text()==="✓";}).length>0) participated++; });
  $("#reportTotal").text(total); $("#reportPresent").text(present); $("#reportPart").text(participated);
  $("#barTotal").css("height",total*25+"px").text(total);
  $("#barPresent").css("height",present*25+"px").text(present);
  $("#barPart").css("height",participated*25+"px").text(participated);
  $("#reportSection").show();
}
$("#showReportBtn").click(updateReport);

// ------------------- Search -------------------
$("#searchName").on("keyup", function(){ const value=$(this).val().toLowerCase(); $("#studentsTable tbody tr").filter(function(){ const first=$(this).find("td:eq(2)").text().toLowerCase(); const last=$(this).find("td:eq(1)").text().toLowerCase(); $(this).toggle(first.includes(value)||last.includes(value)); }); });

// ------------------- Initialize -------------------
renderStudents();
</script>

</main>
</body>
</html>