<?php
session_start();
require 'config/connection.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php"); exit;
}

$viewId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$flash = $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_id'])) {
  $replyId = (int)$_POST['reply_id'];
  $replyMsg = trim($_POST['reply_message'] ?? '');
  $replySub = trim($_POST['reply_subject'] ?? '');
  if ($replyMsg === '' || $replySub === '') {
    $err = 'Subject and message are required.';
  } else {

    $q = $conn->prepare("SELECT name,email,subject FROM contact_messages WHERE user_id=?");
    $q->bind_param("i", $replyId);
    $q->execute();
    $res = $q->get_result();
    if ($res->num_rows !== 1) {
      $err = 'Message not found.';
    } else {
      $orig = $res->fetch_assoc();
      // send email via PHPMailer
      require __DIR__ . '/vendor/autoload.php';
      $cfg = include __DIR__ . '/config/mail.php';

      $mail = new PHPMailer\PHPMailer\PHPMailer(true);
      try {
        $mail->isSMTP();
        $mail->Host       = $cfg['host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $cfg['username'];
        $mail->Password   = $cfg['password'];
        $mail->SMTPSecure = $cfg['encryption'];
        $mail->Port       = $cfg['port'];

        $mail->setFrom($cfg['from_email'], $cfg['from_name']);
        $mail->addAddress($orig['email'], $orig['name']);
        if (!empty($cfg['reply_to'])) $mail->addReplyTo($cfg['reply_to'], $cfg['from_name']);

        $mail->Subject = $replySub;
        $mail->isHTML(true);
        $mail->Body = nl2br(htmlspecialchars($replyMsg));
        $mail->AltBody = $replyMsg;

        $mail->send();

        $upd = $conn->prepare("UPDATE contact_messages
          SET admin_reply=?, status='replied', replied_by=?, replied_at=NOW()
          WHERE user_id=?");
        $adminId = (int)$_SESSION['id'];
        $upd->bind_param("sii", $replyMsg, $adminId, $replyId);
        $upd->execute();
        $upd->close();

        $flash = 'Reply sent to ' . htmlspecialchars($orig['email']) . '.';
        $viewId = $replyId; 
      } catch (Exception $e) {
        $err = 'Email failed: ' . $mail->ErrorInfo;
      }
    }
    $q->close();
  }
}

$single = null;
if ($viewId > 0) {
  $stmt = $conn->prepare("SELECT * FROM contact_messages WHERE user_id=?");
  $stmt->bind_param("i", $viewId);
  $stmt->execute();
  $r = $stmt->get_result();
  if ($r->num_rows === 1) $single = $r->fetch_assoc();
  $stmt->close();
}

$rows = [];
if (!$single) {
  $rs = $conn->query("SELECT user_id,name,email,subject,status,created_at
                      FROM contact_messages ORDER BY created_at DESC");
  while ($row = $rs->fetch_assoc()) $rows[] = $row;
}
?>
<!Doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Admin | Messages</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<!-- Icons + Bootstrap -->
<link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous"/>
<link rel="stylesheet" href="plugins/style.css">
<link rel="stylesheet" href="plugins/admin_sidebar.css">
<link rel="icon" href="website_icon/favicon.png" type="image/png" sizes="64x64">
<style>
body {
    font-family: 'Tinos', serif;
}

.table { 
    width:100%; 
    border-collapse: collapse; 
}
.table th, .table td { 
    padding:10px; 
    border-bottom:1px solid #e5e7eb; 
    text-align:left; 
}
.badge { 
    padding:4px 10px; 
    border-radius:20px; 
    font-size:12px; 
}
.text {
    font-family: "Bricolage Grotesque", sans-serif;
}
h2, th {
    font-family: "Bricolage Grotesque", sans-serif;
    color: #7393A7 !important;
}
.badge.new{ background:#e1f0ff; color:#1e3a8a;}
.badge.replied{ background:#e8f5e9; color:#256029;}
.badge.closed{ background:#fff4e5; color:#92400e;}
.card{ background:#fff; border-radius:12px; padding:18px; box-shadow:0 2px 10px rgba(0,0,0,.05); }
.actions a{ text-decoration:none; color:#3b82f6; }
.error-message{background:#fde2e1;color:#7f1d1d;padding:10px;border-radius:8px;margin-bottom:10px}
.success-message{background:#e6f7ed;color:#1b5e20;padding:10px;border-radius:8px;margin-bottom:10px}
.input, textarea{ width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:10px; }
button{ padding:10px 16px; border:0; border-radius:10px; background:#6b8398; color:#fff; cursor:pointer;}
button:hover{opacity:.9}
.meta{color:#6b7280;font-size:13px}
.container{max-width:1100px;margin:30px auto;display:grid;grid-template-columns:1fr}
</style>
</head>
<body>
<?php include 'admin_sidebar.php'; ?>

<section class="home-section">
  <div class="home-content">
    <i class='bx bx-menu'></i>
    <span class="text">PharmaSee</span>
  </div>

<div class="container">
  <?php if ($flash): ?><div class="success-message"><?=$flash?></div><?php endif; ?>
  <?php if ($err): ?><div class="error-message"><?=$err?></div><?php endif; ?>

  <?php if ($single): ?>
    <div class="card">
      <a href="admin_messages.php" style="text-decoration:none">&larr; Back to all messages</a>
      <h2 style="margin:10px 0 0 0;">Message #<?= (int)$single['user_id'] ?></h2>
      <p class="meta">
        From: <strong><?=htmlspecialchars($single['name'])?></strong>
        &lt;<?=htmlspecialchars($single['email'])?>&gt; ·
        <?=htmlspecialchars($single['created_at'])?> ·
        <span class="badge <?=htmlspecialchars($single['status'])?>"><?=htmlspecialchars($single['status'])?></span>
      </p>
      <p><strong>Subject:</strong> <?=htmlspecialchars($single['subject'])?></p>
      <div style="white-space:pre-wrap; border:1px solid #e5e7eb; border-radius:10px; padding:12px; background:#fafafa; margin:10px 0;">
        <?=htmlspecialchars($single['message'])?>
      </div>

      <?php if ($single['admin_reply']): ?>
        <h3 style="margin-top:20px;">Last admin reply</h3>
        <div style="white-space:pre-wrap; border:1px solid #e5e7eb; border-radius:10px; padding:12px; background:#f0fdf4; margin-bottom:10px;">
          <?=htmlspecialchars($single['admin_reply'])?>
        </div>
      <?php endif; ?>

      <hr style="margin:16px 0">
      <form method="post">
        <input type="hidden" name="reply_id" value="<?= (int)$single['user_id'] ?>">
        <label>Reply subject</label>
        <input class="input" name="reply_subject" value="<?= 'Re: ' . htmlspecialchars($single['subject']) ?>" required>
        <label style="margin-top:10px; display:block;">Reply message</label>
        <textarea name="reply_message" rows="6" required></textarea>
        <div style="margin-top:10px">
          <button type="submit">Send reply via email</button>
        </div>
      </form>
    </div>
  <?php else: ?>
    <div class="card">
      <h2 style="margin:0 0 10px 0;">User Messages</h2>
      <table class="table">
        <thead>
          <tr>
            <th>#</th><th>Name</th><th>Email</th><th>Subject</th><th>Status</th><th>Created</th><th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($rows)): ?>
          <tr><td colspan="7">No messages yet.</td></tr>
        <?php else: foreach ($rows as $row): ?>
          <tr>
            <td><?= (int)$row['user_id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['subject']) ?></td>
            <td><span class="badge <?=htmlspecialchars($row['status'])?>"><?=htmlspecialchars($row['status'])?></span></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
            <td class="actions"><a href="admin_messages.php?id=<?= (int)$row['user_id'] ?>">View/Reply</a></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
</section>

  <script src="source/sidebar.js"></script>
  <script src="source/homepage.js"></script>
</body>
</html>