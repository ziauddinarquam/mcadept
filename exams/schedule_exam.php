<?php
require '../includes/db.php';
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['teacher','admin'])) { header('Location: ../index.php'); exit; }
$pdo = pdo_connect();
$msg='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $class = $_POST['class'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $stmt = $pdo->prepare('INSERT INTO exams (title, class, subject, exam_date, time, created_by) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$title, $class, $subject, $date, $time, $_SESSION['user']['id'] ?? null]);
    $msg = 'Exam scheduled';
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Schedule Exam</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body><div class="container mt-4">
<h4>Schedule Exam</h4>
<?php if($msg) echo "<div class='alert alert-success'>".htmlspecialchars($msg)."</div>"; ?>
<form method="post" class="row g-2">
 <div class="col-md-3"><input name="title" class="form-control" placeholder="Title" required></div>
 <div class="col-md-2"><input name="class" class="form-control" placeholder="Class"></div>
 <div class="col-md-3"><input name="subject" class="form-control" placeholder="Subject"></div>
 <div class="col-md-2"><input type="date" name="date" class="form-control"></div>
 <div class="col-md-2"><input type="time" name="time" class="form-control"></div>
 <div class="col-md-12 mt-2"><button class="btn btn-primary">Schedule</button></div>
</form>
</div></body></html>
