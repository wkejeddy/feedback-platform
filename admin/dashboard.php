<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
require_once '../config/db.php';
$page = 'dashboard';
$db   = getDB();

$totalStudents = $db->query("SELECT COUNT(*) c FROM students")->fetch_assoc()['c'];
$totalFeedback = $db->query("SELECT COUNT(*) c FROM feedback")->fetch_assoc()['c'];
$totalCourses  = $db->query("SELECT COUNT(*) c FROM courses")->fetch_assoc()['c'];
$avgRating     = $db->query("SELECT ROUND(AVG(rating),1) avg FROM feedback")->fetch_assoc()['avg'] ?? '—';

$courseStats = $db->query("
    SELECT c.name, c.code, c.instructor,
           ROUND(AVG(f.rating),1) avg_rating,
           COUNT(f.id) total
    FROM courses c
    LEFT JOIN feedback f ON f.course_id = c.id
    GROUP BY c.id ORDER BY avg_rating DESC");

$recent = $db->query("
    SELECT f.rating, f.comment, f.submitted_at,
           s.name student, c.name course
    FROM feedback f
    JOIN students s ON s.id=f.student_id
    JOIN courses  c ON c.id=f.course_id
    ORDER BY f.submitted_at DESC LIMIT 8");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Dashboard – EduFeedback Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css"/>
</head>
<body>
<?php include 'partials/admin_nav.php'; ?>
<div class="container fade-in">
  <div class="page-header">
    <h2>Dashboard</h2>
    <p>Platform overview and recent activity</p>
  </div>

  <!-- Stats -->
  <div class="stats">
    <div class="stat"><div class="stat-label">Students</div><div class="stat-value c1"><?= $totalStudents ?></div></div>
    <div class="stat"><div class="stat-label">Feedback</div><div class="stat-value c2"><?= $totalFeedback ?></div></div>
    <div class="stat"><div class="stat-label">Courses</div><div class="stat-value cg"><?= $totalCourses ?></div></div>
    <div class="stat"><div class="stat-label">Avg Rating</div><div class="stat-value cy"><?= $avgRating ?> ★</div></div>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:32px">
    <!-- Course ratings -->
    <div>
      <div class="section-title">Course Ratings</div>
      <div style="display:flex;flex-direction:column;gap:12px">
        <?php while ($c = $courseStats->fetch_assoc()): ?>
        <div class="card" style="padding:16px 20px">
          <div style="display:flex;justify-content:space-between;align-items:flex-start">
            <div>
              <span class="badge badge-purple"><?= htmlspecialchars($c['code']) ?></span>
              <div style="font-weight:600;margin:6px 0 2px;font-size:.92rem"><?= htmlspecialchars($c['name']) ?></div>
              <div style="font-size:.8rem;color:var(--muted)"><?= htmlspecialchars($c['instructor']) ?></div>
            </div>
            <div style="text-align:right">
              <div style="color:var(--yellow);font-size:1rem"><?= stars((int)round($c['avg_rating'])) ?></div>
              <div style="font-size:.8rem;color:var(--muted);margin-top:2px"><?= $c['avg_rating']??'—' ?> · <?= $c['total'] ?> reviews</div>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
      </div>
    </div>

    <!-- Recent feedback -->
    <div>
      <div class="section-title">Recent Feedback</div>
      <div style="display:flex;flex-direction:column;gap:10px">
        <?php while ($r = $recent->fetch_assoc()): ?>
        <div class="card" style="padding:14px 18px">
          <div style="display:flex;justify-content:space-between;margin-bottom:4px">
            <span style="font-weight:600;font-size:.88rem"><?= htmlspecialchars($r['student']) ?></span>
            <span style="color:var(--yellow);font-size:.85rem"><?= stars($r['rating']) ?></span>
          </div>
          <div style="font-size:.78rem;color:var(--accent1);margin-bottom:5px"><?= htmlspecialchars($r['course']) ?></div>
          <?php if ($r['comment']): ?>
          <div style="font-size:.82rem;color:var(--muted);line-height:1.5"><?= htmlspecialchars(mb_strimwidth($r['comment'],0,90,'…')) ?></div>
          <?php endif; ?>
          <div style="font-size:.75rem;color:var(--muted);margin-top:5px"><?= date('M d, Y', strtotime($r['submitted_at'])) ?></div>
        </div>
        <?php endwhile; ?>
      </div>
    </div>
  </div>
</div>
<?php $db->close(); ?>
</body>
</html>
