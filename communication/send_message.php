<?php
require '../includes/db.php';
if (!isset($_SESSION['role'])) { header('Location: ../index.php'); exit; }
$pdo = pdo_connect();
$roles = ['admin','teacher','student'];
$msg='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role_to = $_POST['role_to'] ?? 'student';
    $receiver_id = intval($_POST['receiver_id'] ?? 0);
    $subject = $_POST['subject'] ?? '';
    $body = $_POST['body'] ?? '';
    $stmt = $pdo->prepare('INSERT INTO messages (sender_id, receiver_id, role_from, role_to, subject, body) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$_SESSION['user']['id'], $receiver_id, $_SESSION['role'], $role_to, $subject, $body]);
    $msg = 'Message sent';
}
$users = $pdo->query('SELECT id, name, username FROM admins UNION SELECT id, name, username FROM teachers UNION SELECT id, name, username FROM students')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Send Message</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body><div class="container mt-4">
<h4>Send Message</h4>
<?php if($msg) echo "<div class='alert alert-success'>".htmlspecialchars($msg)."</div>"; ?>
<form method="post" class="row g-2">
 <div class="col-md-3"><select name="role_to" class="form-select"><?php foreach($roles as $r) echo "<option>$r</option>"; ?></select></div>
 <div class="col-md-4"><input name="receiver_id" class="form-control" placeholder="Receiver ID (see users table)"></div>
 <div class="col-md-3"><input name="subject" class="form-control" placeholder="Subject"></div>
 <div class="col-md-12"><textarea name="body" class="form-control" placeholder="Message"></textarea></div>
 <div class="col-md-12 mt-2"><button class="btn btn-primary">Send</button></div>
</form>
</div></body></html>
