<?php
require 'includes/db.php';

$err = '';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $name     = trim($_POST['name'] ?? '');
    $class    = trim($_POST['class'] ?? '');
    $email    = trim($_POST['email'] ?? '');

    if (!$username || !$password || !$name) {
        $err = 'Please fill all required fields';
    } else {

        $pdo = pdo_connect();

        // check username
        $check = $pdo->prepare(
            "SELECT id FROM students WHERE username = ?"
        );
        $check->execute([$username]);

        if ($check->fetch()) {
            $err = 'Username already exists';
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            // ✅ FIXED QUERY (quoted + correct column)
            $insert = $pdo->prepare(
                "INSERT INTO students (username, password, name, email)
                 VALUES (?, ?, ?, ?)"
            );

            // ✅ FIXED PARAM COUNT
            $insert->execute([
                $username,
                $hash,
                $name,
                $email
            ]);

            $msg = 'Registration successful. You may login.';
        }
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Register Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card p-4">

<h4>Student Registration</h4>

<?php if ($err): ?>
<div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
<?php endif; ?>

<?php if ($msg): ?>
<div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<form method="post">
    <div class="mb-2">
        <label>Full name</label>
        <input name="name" class="form-control" required>
    </div>
    <div class="mb-2">
        <label>Username</label>
        <input name="username" class="form-control" required>
    </div>
    <div class="mb-2">
        <label>Password</label>
        <input name="password" type="password" class="form-control" required>
    </div>
    <div class="mb-2">
        <label>Class</label>
        <input name="class" class="form-control">
    </div>
    <div class="mb-2">
        <label>Email</label>
        <input name="email" type="email" class="form-control">
    </div>
    <button class="btn btn-success">Register</button>
</form>

</div>
</div>
</div>
</div>
</body>
</html>
