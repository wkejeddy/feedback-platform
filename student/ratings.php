<?php
session_start();
if (!isset($_SESSION['student_id'])) { header('Location: login.php'); exit; }
require_once '../config/db.php';
$page='ratings';
$db=getDB();

$courseRatings=$db->query("
    SELECT c.name, c.code, c.instructor,
           ROUND(AVG(f.rating),1) avg_rating,
           COUNT(f.id) total,
           SUM(f.rating=5) r5,SUM(f.rating=4) r4,
           SUM(f.rating=3) r3,SUM(f.rating=2) r2,SUM(f.rating=1) r1
    FROM courses c LEFT JOIN feedback f ON f.course_id=c.id
    GROUP BY c.id ORDER BY avg_rating DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Ratings – EduFeedback</title>
  <link rel="stylesheet" href="../assets/css/style.css"/>
</head>
<body>
<?php include 'partials/student_nav.php'; ?>
<div class="container-sm fade-in">
  <div class="page-header"><h2>Course Ratings</h2><p>See how all courses are rated by students</p></div>

  <div style="display:flex;flex-direction:column;gap:18px">
  <?php while($c=$courseRatings->fetch_assoc()):
    $avg=$c['avg_rating']??0;
    $total=$c['total'];
  ?>
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:14px">
      <div>
        <span class="badge badge-purple"><?= htmlspecialchars($c['code']) ?></span>
        <div style="font-weight:700;font-size:1rem;margin-top:6px"><?= htmlspecialchars($c['name']) ?></div>
        <div style="font-size:.8rem;color:var(--muted)"><?= htmlspecialchars($c['instructor']??'—') ?></div>
      </div>
      <div style="text-align:right">
        <div style="font-family:'Syne',sans-serif;font-size:2rem;font-weight:800;color:var(--yellow)"><?= $avg ?: '—' ?></div>
        <div style="color:var(--yellow);font-size:.9rem"><?= $avg ? stars((int)round($avg)) : '—' ?></div>
        <div style="font-size:.75rem;color:var(--muted)"><?= $total ?> review<?= $total!=1?'s':'' ?></div>
      </div>
    </div>

    <?php if($total>0): ?>
    <?php foreach([5=>$c['r5'],4=>$c['r4'],3=>$c['r3'],2=>$c['r2'],1=>$c['r1']] as $star=>$count):
      $pct=$total?round($count/$total*100):0; ?>
    <div class="bar-row">
      <div class="bar-label"><?= $star ?> ★</div>
      <div class="bar-track"><div class="bar-fill" style="width:<?= $pct ?>%"></div></div>
      <div class="bar-count"><?= $count ?></div>
    </div>
    <?php endforeach; ?>
    <?php else: ?>
    <p style="font-size:.85rem;color:var(--muted)">No ratings yet for this course.</p>
    <?php endif; ?>
  </div>
  <?php endwhile; ?>
  </div>
</div>
<?php $db->close(); ?>
</body>
</html>
