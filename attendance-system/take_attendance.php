<?php
// take_attendance.php
// Exercise 2: Load students from students.json, show Present/Absent list,
// on submit save attendance_YYYY-MM-DD.json or show message if already taken.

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
    // Expecting status array: status[student-id] => 'present'|'absent'
    $statuses = isset($_POST['status']) && is_array($_POST['status']) ? $_POST['status'] : [];

    $filename = __DIR__ . '/attendance_' . date('Y-m-d') . '.json';

    if (file_exists($filename)) {
        $error = 'Attendance for today has already been taken.';
    } else {
        $attendance = [];
        // For each student from the students file, record their status (default to absent if missing)
        foreach ($students as $s) {
            $id = isset($s['student-id']) ? $s['student-id'] : (isset($s['student-id']) ? $s['student-id'] : '');
            if ($id === '') continue;
            $status = isset($statuses[$id]) ? $statuses[$id] : 'absent';
            $status = $status === 'present' ? 'present' : 'absent';
            $attendance[] = [
                'student_id' => $id,
                'status' => $status
            ];
        }

        // Save attendance JSON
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
  <title>Take Attendance</title>
  <link rel="stylesheet" href="css/style.css">
  </head>
<body>
<header class="header">
  <div class="container">
    <a class="brand" href="index.php">
      <div class="logo">SA</div>
      <h1>Take Attendance</h1>
    </a>
    <nav class="nav">
      <a href="index.php">Home</a>
      <a href="attendance.php">Attendance</a>
      <a href="add_presence.php">Add Presence</a>
      <a href="reports.php">Reports</a>
      <a href="logout.php">Logout</a>
    </nav>
  </div>
</header>

<main class="container">
  <section class="card">
    <h2>Take Attendance for <?php echo date('Y-m-d'); ?></h2>

    <?php if ($message): ?>
      <div class="msg-success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="msg-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if (!$students): ?>
      <p>No students found in <code>students.json</code>.</p>
    <?php else: ?>
    <form method="post">
      <?php foreach ($students as $s):
        $id = isset($s['student-id']) ? $s['student-id'] : '';
        $name = isset($s['name']) ? $s['name'] : '';
        $groupe = isset($s['groupe']) ? $s['groupe'] : '';
        if ($id === '') continue;
      ?>
        <div class="student-row">
          <div class="student-name"><?php echo htmlspecialchars($name . ' ' . $groupe . ' (' . $id . ')'); ?></div>
          <div class="radio-group">
            <label><input type="radio" name="status[<?php echo htmlspecialchars($id); ?>]" value="present" checked> Present</label>
            <label><input type="radio" name="status[<?php echo htmlspecialchars($id); ?>]" value="absent"> Absent</label>
          </div>
        </div>
      <?php endforeach; ?>

      <div style="margin-top:12px;display:flex;gap:8px">
        <button type="submit" class="btn">Save Attendance</button>
        <a href="attendance.php" class="btn btn-cancel">Back</a>
      </div>
    </form>
    <?php endif; ?>
  </section>
</main>
</body>
</html>
