<?php
session_start();
if (!isset($_SESSION['student_id'])) { header('Location: login.php'); exit; }
require_once '../config/db.php';
$page='view';
$db=getDB();

$sid=$_SESSION['student_id'];
$list=$db->prepare("
    SELECT f.rating,f.comment,f.submitted_at,c.name course,c.code,c.instructor
    FROM feedback f JOIN courses c ON c.id=f.course_id
    WHERE f.student_id=? ORDER BY f.submitted_at DESC");
$list->bind_param('i',$sid); $list->execute();
$rows=$list->get_result();

$stats=$db->prepare("SELECT COUNT(*) total, ROUND(AVG(rating),1) avg FROM feedback WHERE student_id=?");
$stats->bind_param('i',$sid); $stats->execute();
$stat=$stats->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>My Feedback – EduFeedback</title>
  <link rel="stylesheet" href="../assets/css/style.css"/>
</head>
<body>
<?php include 'partials/student_nav.php'; ?>
<div class="container-sm fade-in">
  <div class="page-header"><h2>My Feedback</h2><p>All feedback submissions you've made</p></div>

  <div class="stats" style="grid-template-columns:1fr 1fr;margin-bottom:28px">
    <div class="stat"><div class="stat-label">Submitted</div><div class="stat-value c2"><?= $stat['total'] ?></div></div>
    <div class="stat"><div class="stat-label">My Avg Rating</div><div class="stat-value cy"><?= $stat['avg']??'—' ?> ★</div></div>
  </div>

  <?php if ($stat['total']==0): ?>
  <div class="card" style="text-align:center;padding:48px">
    <div style="font-size:2.5rem;margin-bottom:12px">📭</div>
    <p style="color:var(--muted)">You haven't submitted any feedback yet.</p>
    <a href="feedback.php" class="btn btn-secondary" style="margin-top:16px">Submit Your First Feedback</a>
  </div>
  <?php else: ?>
  <div style="display:flex;flex-direction:column;gap:14px">
    <?php while($r=$rows->fetch_assoc()): ?>
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px">
        <div>
          <span class="badge badge-purple"><?= htmlspecialchars($r['code']) ?></span>
          <div style="font-weight:600;font-size:.95rem;margin-top:6px"><?= htmlspecialchars($r['course']) ?></div>
          <div style="font-size:.8rem;color:var(--muted)"><?= htmlspecialchars($r['instructor']) ?></div>
        </div>
        <div style="text-align:right">
          <div style="color:var(--yellow);font-size:1.1rem"><?= stars($r['rating']) ?></div>
          <div style="font-size:.75rem;color:var(--muted);margin-top:3px"><?= date('M d, Y',strtotime($r['submitted_at'])) ?></div>
        </div>
      </div>
      <?php if($r['comment']): ?>
      <div style="background:var(--surface);border-radius:10px;padding:12px 14px;font-size:.88rem;color:var(--muted);line-height:1.6;border:1px solid var(--border)">
        "<?= nl2br(htmlspecialchars($r['comment'])) ?>"
      </div>
      <?php endif; ?>
    </div>
    <?php endwhile; ?>
  </div>
  <?php endif; ?>
</div>
<?php $db->close(); ?>
</body>
</html>
