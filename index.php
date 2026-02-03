<?php
require 'includes/db.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? '';
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$role || !$username || !$password) $err = 'Fill all fields';
    else {
        $pdo = pdo_connect();
        if ($role === 'admin') {
            $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = ?');
        } elseif ($role === 'teacher') {
            $stmt = $pdo->prepare('SELECT * FROM teachers WHERE username = ?');
        } else {
            $stmt = $pdo->prepare('SELECT * FROM students WHERE username = ?');
        }
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['role'] = $role;
            $_SESSION['user'] = $user;
            if ($role === 'admin') header('Location: dashboard/admin_dashboard.php');
            elseif ($role === 'teacher') header('Location: dashboard/teacher_dashboard.php');
            else header('Location: dashboard/student_dashboard.php');
            exit;
        } else {
            $err = 'Invalid credentials';
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>EMS - Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card p-4">
        <h4 class="mb-3">Education Management System - Login</h4>
        <?php if($err): ?><div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div><?php endif; ?>
        <form method="post">
          <div class="mb-2">
            <label class="form-label">Role</label>
            <select name="role" class="form-select">
              <option value="student">Student</option>
              <option value="teacher">Teacher</option>
              <option value="admin">Admin</option>
            </select>
          </div>
          <div class="mb-2"><label class="form-label">Username</label><input name="username" class="form-control" required></div>
          <div class="mb-2"><label class="form-label">Password</label><input name="password" type="password" class="form-control" required></div>
          <button class="btn btn-primary">Login</button>
          <a class="btn btn-link" href="register.php">Student Register</a>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
