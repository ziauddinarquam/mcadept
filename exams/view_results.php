<?php
session_start();
require '../includes/db.php';
$pdo = pdo_connect();

$role = $_SESSION['role'] ?? 'student';
$username = $_SESSION['username'] ?? '';

// We use exam_name and title because your 'results' table does NOT have exam_id
$sql = ($role === 'teacher' || $role === 'admin') 
    ? "SELECT r.*, e.exam_date FROM results r LEFT JOIN exams e ON r.exam_name = e.title ORDER BY r.created_at DESC"
    : "SELECT r.*, e.exam_date FROM results r LEFT JOIN exams e ON r.exam_name = e.title WHERE r.username = ? ORDER BY r.created_at DESC";

$stmt = $pdo->prepare($sql);

if ($role === 'student') {
    $stmt->execute([$username]);
} else {
    $stmt->execute();
}

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
    <title>Results</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light p-5">
    <div class="container bg-white shadow p-4">
        <h3>Exam Results</h3>
        <table class="table table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <?php if ($role !== 'student'): ?><th>Student</th><?php endif; ?>
                    <th>Exam</th>
                    <th>Subject</th>
                    <th>Marks</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $r): ?>
                <tr>
                    <?php if ($role !== 'student'): ?><td><?= htmlspecialchars($r['username']) ?></td><?php endif; ?>
                    <td><?= htmlspecialchars($r['exam_name']) ?></td>
                    <td><?= htmlspecialchars($r['subject']) ?></td>
                    <td><?= htmlspecialchars($r['marks']) ?></td>
                    <td><?= htmlspecialchars($r['grade']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>