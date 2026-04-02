<?php
session_start();
if (isset($_SESSION['admin_id'])) { header('Location: dashboard.php'); exit; }
require_once '../config/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    if ($email && $pass) {
        $db   = getDB();
        $stmt = $db->prepare("SELECT id,name,password FROM admins WHERE email=?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        if ($row && password_verify($pass, $row['password'])) {
            $_SESSION['admin_id']   = $row['id'];
            $_SESSION['admin_name'] = $row['name'];
            header('Location: dashboard.php'); exit;
        }
        $error = 'Invalid email or password.';
        $stmt->close(); $db->close();
    } else { $error = 'Please fill in all fields.'; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Admin Login – EduFeedback</title>
  <link rel="stylesheet" href="../assets/css/style.css"/>
</head>
<body class="auth-page">
  <div class="blob blob1"></div><div class="blob blob2"></div>
  <div class="auth-box fade-in">
    <a href="../index.html" class="back-link">← Back to Home</a>
    <div class="auth-icon purple">🛡️</div>
    <div class="auth-title">Admin Login</div>
    <div class="auth-sub">Access the administrator panel</div>
    <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST">
      <div class="field"><label>Email</label><input type="email" name="email" placeholder="wkejeddy@edufeedback.com" required/></div>
      <div class="field"><label>Password</label><input type="password" name="password" placeholder="••••••••" required/></div>
      <button type="submit" class="btn btn-primary btn-block">Sign In as Admin</button>
    </form>
   
</body>
</html>
