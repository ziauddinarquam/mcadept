<?php
session_start();
require '../includes/db.php';

$pdo = pdo_connect();

if (!isset($_SESSION['role'])) {
    header('Location: ../index.php');
    exit;
}

// TEMP: hardcoded class (later you can use session)
$class = 'MCA';

// ✅ MATCHES YOUR REAL COLUMNS: class, time_slot
$stmt = $pdo->prepare("
    SELECT day, time_slot, subject, class
    FROM timetable
    WHERE class = ?
    ORDER BY FIELD(day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'),
             time_slot
");
$stmt->execute([$class]);
$tt = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Timetable</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h4>Timetable</h4>

<table class="table table-bordered">
<thead>
<tr>
    <th>Day</th>
    <th>Time Slot</th>
    <th>Subject</th>
    <th>Class</th>
</tr>
</thead>
<tbody>
<?php foreach ($tt as $r): ?>
<tr>
    <td><?= htmlspecialchars($r['day']) ?></td>
    <td><?= htmlspecialchars($r['time_slot']) ?></td>
    <td><?= htmlspecialchars($r['subject']) ?></td>
    <td><?= htmlspecialchars($r['class']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</body>
</html>
