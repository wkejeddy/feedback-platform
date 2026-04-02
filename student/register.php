<?php
session_start();
require_once '../config/db.php';
$error=$success='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name=$_POST['name']??''; $email=trim($_POST['email']??'');
    $sid=$_POST['student_id']??''; $dept=trim($_POST['department']??'');
    $pass=$_POST['password']??''; $conf=$_POST['confirm']??'';
    if (!$name||!$email||!$pass||!$conf) { $error='All required fields must be filled.'; }
    elseif ($pass!==$conf)               { $error='Passwords do not match.'; }
    elseif (strlen($pass)<6)             { $error='Password must be at least 6 characters.'; }
    else {
        $db=getDB(); $hash=password_hash($pass,PASSWORD_BCRYPT);
        $s=$db->prepare("INSERT INTO students(name,email,student_id,department,password) VALUES(?,?,?,?,?)");
        $s->bind_param('sssss',$name,$email,$sid,$dept,$hash);
        $s->execute() ? $success='Account created! You can now log in.' : $error='Email or Student ID already registered.';
        $s->close(); $db->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Register – EduFeedback</title>
  <link rel="stylesheet" href="../assets/css/style.css"/>
</head>
<body class="auth-page">
  <div class="blob blob1" style="background:var(--accent2)"></div>
  <div class="blob blob2" style="background:var(--accent1)"></div>
  <div class="auth-box fade-in" style="max-width:460px">
    <a href="login.php" class="back-link">← Back to Login</a>
    <div class="auth-icon pink">📝</div>
    <div class="auth-title">Create Account</div>
    <div class="auth-sub">Register to start submitting feedback</div>
    <?php if($error):   ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?> <a href="login.php" style="color:var(--green)">Login →</a></div><?php endif; ?>
    <form method="POST">
      <div class="field"><label>Full Name *</label><input type="text" name="name" required/></div>
      <div class="field"><label>Email *</label><input type="email" name="email" required/></div>
      <div class="field"><label>Student ID</label><input type="text" name="student_id" placeholder="e.g. STU2025001"/></div>
      <div class="field"><label>Department</label><input type="text" name="department" placeholder="e.g. Computer Science"/></div>
      <div class="field"><label>Password *</label><input type="password" name="password" placeholder="Min. 6 characters" required/></div>
      <div class="field"><label>Confirm Password *</label><input type="password" name="confirm" required/></div>
      <button type="submit" class="btn btn-secondary btn-block">Create Account</button>
    </form>
  </div>
</body>
</html>
