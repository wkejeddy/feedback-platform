<?php
session_start();
if (isset($_SESSION['student_id'])) { header('Location: feedback.php'); exit; }
require_once '../config/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $email = trim($_POST['email']??'');
    $pass  = $_POST['password']??'';
    if ($email && $pass) {
        $db   = getDB();
        $stmt = $db->prepare("SELECT id,name,password FROM students WHERE email=?");
        $stmt->bind_param('s',$email); $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        if ($row && password_verify($pass,$row['password'])) {
            $_SESSION['student_id']   = $row['id'];
            $_SESSION['student_name'] = $row['name'];
            header('Location: feedback.php'); exit;
        }
        $error='Invalid email or password.';
        $stmt->close(); $db->close();
    } else { $error='Please fill in all fields.'; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Student Login – EduFeedback</title>
  <link rel="stylesheet" href="../assets/css/style.css"/>
  <style>:root{ --accent1:#ff6584; } input:focus{ border-color:var(--accent2)!important; }</style>
</head>
<body class="auth-page">
  <div class="blob blob1" style="background:var(--accent2)"></div>
  <div class="blob blob2" style="background:var(--accent1)"></div>
  <div class="auth-box fade-in">
    <a href="../index.html" class="back-link">← Back to Home</a>
    <div class="auth-icon pink">🎓</div>
    <div class="auth-title">Student Login</div>
    <div class="auth-sub">Sign in to submit course feedback</div>
    <?php if($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST">
      <div class="field"><label>Email</label><input type="email" name="email" placeholder="you@school.com" required/></div>
      <div class="field"><label>Password</label><input type="password" name="password" placeholder="••••••••" required/></div>
      <button type="submit" class="btn btn-secondary btn-block">Sign In</button>
    </form>
    <div class="auth-links">No account? <a href="register.php">Register here</a></div>
  </div>
</body>
</html>
