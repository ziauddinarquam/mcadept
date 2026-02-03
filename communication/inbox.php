<?php
require '../includes/db.php';
if (!isset($_SESSION['role'])) { header('Location: ../index.php'); exit; }
$pdo = pdo_connect();
$role = $_SESSION['role'];
$uid = $_SESSION['user']['id'];
// inbox: messages where receiver_id matches user's id AND role_to matches role
$stmt = $pdo->prepare('SELECT * FROM messages WHERE receiver_id = ? AND role_to = ? ORDER BY sent_at DESC');
$stmt->execute([$uid, $role]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Inbox</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body><div class="container mt-4">
<h4>Inbox</h4>
<table class="table"><thead><tr><th>From</th><th>Subject</th><th>Message</th><th>Time</th></tr></thead><tbody>
<?php foreach($messages as $m): ?>
<tr><td><?php echo htmlspecialchars($m['role_from'].'#'.$m['sender_id']);?></td><td><?php echo htmlspecialchars($m['subject']);?></td><td><?php echo htmlspecialchars($m['body']);?></td><td><?php echo htmlspecialchars($m['sent_at']);?></td></tr>
<?php endforeach; ?>
</tbody></table>
<a class="btn btn-primary" href="send_message.php">Send Message</a>
</div></body></html>
