<?php
// add_presence.php
// Simple presence page: check students who are present and save attendance_YYYY-MM-DD.json
date_default_timezone_set('UTC');

$studentsFile = __DIR__ . '/students.json';
$message = '';
$error = '';

// Load students
if (file_exists($studentsFile)) {
    $studentsJson = file_get_contents($studentsFile);
    $students = json_decode($studentsJson, true);
    if (!is_array($students)) $students = [];
} else {
    $students = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $present = isset($_POST['present']) && is_array($_POST['present']) ? $_POST['present'] : [];
    $filename = __DIR__ . '/attendance_' . date('Y-m-d') . '.json';

    if (file_exists($filename)) {
        $error = 'Attendance for today has already been taken.';
    } else {
        $attendance = [];
        foreach ($students as $s) {
            $id = isset($s['student-id']) ? $s['student-id'] : '';
            if ($id === '') continue;
            $status = isset($present[$id]) ? 'present' : 'absent';
            $attendance[] = ['student_id' => $id, 'status' => $status];
        }

        $saved = file_put_contents($filename, json_encode($attendance, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        if ($saved === false) {
            $error = 'Failed to save attendance file.';
        } else {
            $message = 'Attendance saved to ' . basename($filename);
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Add Presence</title>
<link rel="stylesheet" href="css/style.css">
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
th,td{border:1px solid #ddd;padding:6px 8px;text-align:left;}
th{background:#d1fae5;}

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
</style>
<script>
  function toggleAll(checked) {
    const inputs = document.querySelectorAll('input[type=checkbox][name^="present["]');
    inputs.forEach(i => i.checked = checked);
  }
</script>
</head>
<body>

<header class="header">
<div class="container">
  <a class="brand" href="index.php" style="display:flex;align-items:center;text-decoration:none;color:inherit;">
    <div class="logo">SA</div>
    <h1>Add Presence</h1>
  </a>
  <nav class="nav">
    <a href="index.php">Home</a>
    <a href="attendance.php">Attendance</a>
    <a href="add_presence.php" class="active">Add Presence</a>
    <a href="manage_students.php">Manage Students</a>
    <a href="session_management.php">Sessions</a>
    <a href="reports.php">Reports</a>
    <a href="logout.php">Logout</a>
  </nav>
</div>
</header>

<main class="container">

<section class="card">
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap;gap:10px">
<h3>Mark Present Students for <?php echo date('Y-m-d'); ?></h3>
</div>

<?php if ($message): ?>
  <div style="color:#0f5132;font-weight:700;margin-bottom:12px"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>
<?php if ($error): ?>
  <div style="color:#b91c1c;font-weight:700;margin-bottom:12px"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if (!$students): ?>
  <p>No students found in <code>students.json</code>.</p>
<?php else: ?>
<div style="display:flex;gap:4px;margin-bottom:12px">
  <button class="btn" type="button" onclick="toggleAll(true)">Mark All Present</button>
  <button class="btn btn-cancel" type="button" onclick="toggleAll(false)">Clear All</button>
</div>

<form method="post">
<div class="table-wrap">
<table>
<thead>
<tr><th>Student</th><th>Present</th></tr>
</thead>
<tbody>
<?php foreach ($students as $s):
  $id = isset($s['student-id']) ? $s['student-id'] : '';
  $name = isset($s['name']) ? $s['name'] : '';
  $groupe = isset($s['groupe']) ? $s['groupe'] : '';
  if ($id === '') continue;
?>
  <tr>
    <td><?php echo htmlspecialchars($name . ' ' . $groupe . ' (' . $id . ')'); ?></td>
    <td><input type="checkbox" name="present[<?php echo htmlspecialchars($id); ?>]" value="1"></td>
  </tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<div style="margin-top:12px;display:flex;gap:4px">
  <button type="submit" class="btn">Save Presence</button>
  <a href="attendance.php" class="btn btn-cancel" style="display:inline-block;padding:8px 16px;text-decoration:none;color:white">Back</a>
</div>
</form>
<?php endif; ?>
</section>

</main>
</body>
</html>
