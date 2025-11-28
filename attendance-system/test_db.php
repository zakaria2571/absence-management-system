<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Database Connection Test</title>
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
.success{color:#0f5132;font-weight:700;background:#d1fae5;padding:12px;border-radius:4px;margin-bottom:12px;}
.error{color:#b91c1c;font-weight:700;background:#fee2e2;padding:12px;border-radius:4px;margin-bottom:12px;}
.info{color:#0c4a6e;font-weight:700;background:#e0f2fe;padding:12px;border-radius:4px;margin-bottom:12px;}
</style>
</head>
<body>

<header class="header">
<div class="container">
  <a class="brand" href="index.php" style="display:flex;align-items:center;text-decoration:none;color:inherit;">
    <div class="logo">SA</div>
    <h1>DB Connection Test</h1>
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
<h2>Database Connection Test</h2>

<?php
// Test database connection
require_once 'config.php';

echo '<div class="info">Configuration loaded:</div>';
echo '<ul>';
echo '<li><strong>Host:</strong> ' . htmlspecialchars(DB_HOST) . '</li>';
echo '<li><strong>User:</strong> ' . htmlspecialchars(DB_USER) . '</li>';
echo '<li><strong>Database:</strong> ' . htmlspecialchars(DB_NAME) . '</li>';
echo '</ul>';

try {
    $connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($connection->connect_error) {
        throw new Exception('Connection failed: ' . $connection->connect_error);
    }
    
    $connection->set_charset("utf8mb4");
    
    echo '<div class="success">✓ Database connection successful!</div>';
    echo '<p>You can now use the database for the attendance system.</p>';
    
    $connection->close();
    
} catch (Exception $e) {
    echo '<div class="error">✗ Connection failed: ' . htmlspecialchars($e->getMessage()) . '</div>';
    echo '<p>Please check your database configuration in <code>config.php</code>.</p>';
}
?>

</section>

</main>
</body>
</html>
