<?php
require '../includes/db.php';
if (!isset($_SESSION['role'])) { header('Location: ../index.php'); exit; }
$pdo = pdo_connect();
if ($_SESSION['role'] === 'student') {
    $stmt = $pdo->prepare('SELECT id FROM students WHERE username = ?');
    $stmt->execute([$_SESSION['user']['username']]);
    $sid = $stmt->fetchColumn();
    $rows = $pdo->prepare('SELECT date, status FROM attendance WHERE student_id = ? ORDER BY date DESC LIMIT 100');
    $rows->execute([$sid]);
    $att = $rows->fetchAll(PDO::FETCH_ASSOC);
} else {
    $att = $pdo->query('SELECT a.*, s.name AS student_name FROM attendance a JOIN students s ON s.id=a.student_id ORDER BY a.date DESC LIMIT 200')->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>View Attendance</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body><div class="container mt-4">
<h4>Attendance</h4>
<table class="table"><thead><tr><th>Date</th><?php if($_SESSION['role'] !== 'student') echo '<th>Student</th>'; ?><th>Status</th></tr></thead><tbody>
<?php foreach($att as $r): ?>
<tr><td><?php echo htmlspecialchars($r['date']);?></td><?php if($_SESSION['role']!=='student') echo '<td>'.htmlspecialchars($r['student_name']).'</td>'; ?><td><?php echo htmlspecialchars($r['status']);?></td></tr>
<?php endforeach; ?>
</tbody></table>
</div></body></html>
