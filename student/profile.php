<?php
session_start();
if (!isset($_SESSION['student_id'])) { header('Location: login.php'); exit; }
require_once '../config/db.php';
$page='profile';
$db=getDB();

$sid=$_SESSION['student_id'];
$msg=$err='';

// Update profile
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='update') {
    $name=trim($_POST['name']??'');
    $dept=trim($_POST['department']??'');
    $newpass=$_POST['new_password']??'';
    $confirm=$_POST['confirm_password']??'';
    if (!$name) { $err='Name is required.'; }
    elseif ($newpass && $newpass!==$confirm) { $err='Passwords do not match.'; }
    elseif ($newpass && strlen($newpass)<6)  { $err='Password must be 6+ characters.'; }
    else {
        if ($newpass) {
            $hash=password_hash($newpass,PASSWORD_BCRYPT);
            $s=$db->prepare("UPDATE students SET name=?,department=?,password=? WHERE id=?");
            $s->bind_param('sssi',$name,$dept,$hash,$sid);
        } else {
            $s=$db->prepare("UPDATE students SET name=?,department=? WHERE id=?");
            $s->bind_param('ssi',$name,$dept,$sid);
        }
        $s->execute(); $s->close();
        $_SESSION['student_name']=$name;
        $msg='Profile updated successfully!';
    }
}

$student=$db->prepare("SELECT * FROM students WHERE id=?");
$student->bind_param('i',$sid); $student->execute();
$st=$student->get_result()->fetch_assoc();

$stats=$db->prepare("SELECT COUNT(*) total, ROUND(AVG(rating),1) avg FROM feedback WHERE student_id=?");
$stats->bind_param('i',$sid); $stats->execute();
$stat=$stats->get_result()->fetch_assoc();

$words = array_filter(explode(' ', trim($st['name'])));
$initials = strtoupper(implode('', array_map(fn($w) => $w[0] ?? '', $words)));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Profile – EduFeedback</title>
  <link rel="stylesheet" href="../assets/css/style.css"/>
</head>
<body>
<?php include 'partials/student_nav.php'; ?>
<div class="container fade-in" style="max-width:900px">
  <div class="page-header"><h2>My Profile</h2><p>View and manage your account</p></div>
  <?php if($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <?php if($err): ?><div class="alert alert-error"><?= htmlspecialchars($err) ?></div><?php endif; ?>

  <div class="profile-grid">
    <!-- Left panel -->
    <div>
      <div class="card" style="text-align:center;padding:32px 24px;margin-bottom:16px">
        <div class="avatar"><?= htmlspecialchars(substr($initials,0,2)) ?></div>
        <div style="font-family:'Syne',sans-serif;font-size:1.2rem;font-weight:700;margin-bottom:4px"><?= htmlspecialchars($st['name']) ?></div>
        <div style="font-size:.82rem;color:var(--muted);margin-bottom:12px"><?= htmlspecialchars($st['email']) ?></div>
        <?php if($st['student_id']): ?>
        <span class="badge badge-purple"><?= htmlspecialchars($st['student_id']) ?></span>
        <?php endif; ?>
        <?php if($st['department']): ?>
        <div style="margin-top:8px"><span class="badge badge-green"><?= htmlspecialchars($st['department']) ?></span></div>
        <?php endif; ?>
      </div>

      <div class="card" style="padding:20px 24px">
        <div class="section-title" style="margin-bottom:12px">Activity</div>
        <div style="display:flex;flex-direction:column;gap:10px">
          <div style="display:flex;justify-content:space-between;font-size:.88rem">
            <span style="color:var(--muted)">Feedback Submitted</span>
            <span style="font-weight:600;color:var(--accent2)"><?= $stat['total'] ?></span>
          </div>
          <div style="display:flex;justify-content:space-between;font-size:.88rem">
            <span style="color:var(--muted)">My Avg Rating Given</span>
            <span style="font-weight:600;color:var(--yellow)"><?= $stat['avg']??'—' ?> ★</span>
          </div>
          <div style="display:flex;justify-content:space-between;font-size:.88rem">
            <span style="color:var(--muted)">Member Since</span>
            <span style="font-weight:600"><?= date('M Y',strtotime($st['created_at'])) ?></span>
          </div>
        </div>
      </div>
    </div>

    <!-- Right panel: edit form -->
    <div class="form-card">
      <div class="section-title">Edit Profile</div>
      <form method="POST">
        <input type="hidden" name="action" value="update"/>
        <div class="field"><label>Full Name *</label><input type="text" name="name" value="<?= htmlspecialchars($st['name']) ?>" required/></div>
        <div class="field"><label>Email <span style="color:var(--muted)">(cannot change)</span></label><input type="email" value="<?= htmlspecialchars($st['email']) ?>" disabled style="opacity:.6"/></div>
        <div class="field"><label>Student ID <span style="color:var(--muted)">(cannot change)</span></label><input type="text" value="<?= htmlspecialchars($st['student_id']??'') ?>" disabled style="opacity:.6"/></div>
        <div class="field"><label>Department</label><input type="text" name="department" value="<?= htmlspecialchars($st['department']??'') ?>"/></div>
        <hr style="border:none;border-top:1px solid var(--border);margin:20px 0"/>
        <div class="section-title" style="font-size:.88rem;color:var(--muted)">Change Password (optional)</div>
        <div class="field"><label>New Password</label><input type="password" name="new_password" placeholder="Leave blank to keep current"/></div>
        <div class="field"><label>Confirm New Password</label><input type="password" name="confirm_password"/></div>
        <button type="submit" class="btn btn-secondary btn-block">Save Changes</button>
      </form>
    </div>
  </div>
</div>
<?php $db->close(); ?>
</body>
</html>
