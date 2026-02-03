<?php
require '../includes/db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') { header('Location: ../index.php'); exit; }
$user = $_SESSION['user'];
?>
<!doctype html><html><head><meta charset="utf-8"><title>Teacher Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<nav class="navbar navbar-light bg-light"><div class="container"><span>Teacher: <?php echo htmlspecialchars($user['name']);?></span><a href="../index.php" class="btn btn-sm btn-outline-secondary">Logout</a></div></nav>
<div class="container mt-4">
 <h4>Teacher Dashboard</h4>
 <ul>
   <li><a href="../attendance/mark_attendance.php">Mark Attendance</a></li>
   <li><a href="../exams/schedule_exam.php">Schedule Exams</a></li>
   <li><a href="../exams/view_results.php">Publish/View Results</a></li>
   <li><a href="../communication/inbox.php">Messages</a></li>
 </ul>
</div>
</body></html>
