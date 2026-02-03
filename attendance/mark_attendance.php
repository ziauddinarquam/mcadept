<?php
require '../includes/db.php';
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['teacher','admin'])) { header('Location: ../index.php'); exit; }
$pdo = pdo_connect();
$msg='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'] ?? date('Y-m-d');
    $marks = $_POST['status'] ?? [];
    foreach ($marks as $student_id => $status) {
        $stmt = $pdo->prepare('INSERT INTO attendance (student_id, teacher_id, date, status) VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE status=VALUES(status), teacher_id=VALUES(teacher_id), created_at=CURRENT_TIMESTAMP');
        $stmt->execute([$student_id, $_SESSION['user']['id'] ?? null, $date, $status]);
    }
    $msg = 'Attendance saved for '.$date;
}
$students = $pdo->query('SELECT id, roll_no, name, class FROM students ORDER BY class, roll_no')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Mark Attendance</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body><div class="container mt-4">
<h4>Mark Attendance</h4>
<?php if($msg) echo "<div class='alert alert-success'>".htmlspecialchars($msg)."</div>"; ?>
<form method="post">
 <div class="mb-2"><label>Date</label><input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" class="form-control"></div>
 <table class="table table-sm"><thead><tr><th>Roll</th><th>Name</th><th>Class</th><th>Status</th></tr></thead><tbody>
 <?php foreach($students as $s): ?>
  <tr>
    <td><?php echo htmlspecialchars($s['roll_no']);?></td>
    <td><?php echo htmlspecialchars($s['name']);?></td>
    <td><?php echo htmlspecialchars($s['class']);?></td>
    <td>
      <select name="status[<?php echo $s['id'];?>]" class="form-select form-select-sm">
        <option value="present">Present</option>
        <option value="absent">Absent</option>
        <option value="leave">Leave</option>
      </select>
    </td>
  </tr>
 <?php endforeach; ?>
 </tbody></table>
 <button class="btn btn-primary">Save</button>
</form>
</div></body></html>
