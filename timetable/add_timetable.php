<?php
require '../includes/db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header('Location: ../index.php'); exit; }
$pdo = pdo_connect();
$msg='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class = $_POST['class'] ?? '';
    $day = $_POST['day'] ?? '';
    $time_slot = $_POST['time_slot'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $teacher_id = $_POST['teacher_id'] ?: null;
    $stmt = $pdo->prepare('INSERT INTO timetable (class, day, time_slot, subject, teacher_id) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$class, $day, $time_slot, $subject, $teacher_id]);
    $msg = 'Timetable entry added';
}
$teachers = $pdo->query('SELECT id, name FROM teachers')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Add Timetable</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body><div class="container mt-4">
<h4>Add Timetable</h4>
<?php if($msg) echo "<div class='alert alert-success'>".htmlspecialchars($msg)."</div>"; ?>
<form method="post" class="row g-2">
 <div class="col-md-2"><input name="class" class="form-control" placeholder="Class"></div>
 <div class="col-md-2"><select name="day" class="form-select"><?php foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $d) echo "<option>$d</option>"; ?></select></div>
 <div class="col-md-2"><input name="time_slot" class="form-control" placeholder="Time Slot"></div>
 <div class="col-md-3"><input name="subject" class="form-control" placeholder="Subject"></div>
 <div class="col-md-2"><select name="teacher_id" class="form-select"><option value="">--Teacher--</option><?php foreach($teachers as $t) echo "<option value='{$t['id']}'>".htmlspecialchars($t['name'])."</option>"; ?></select></div>
 <div class="col-md-1"><button class="btn btn-primary">Add</button></div>
</form>
</div></body></html>
