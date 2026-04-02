<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
require_once '../config/db.php';
$page = 'feedback';
$db   = getDB();

// Filters
$filterCourse = (int)($_GET['course'] ?? 0);
$filterRating = (int)($_GET['rating'] ?? 0);
$where = [];
$params = '';
$values = [];
if ($filterCourse) { $where[] = 'f.course_id=?'; $params .= 'i'; $values[] = $filterCourse; }
if ($filterRating) { $where[] = 'f.rating=?';    $params .= 'i'; $values[] = $filterRating; }
$whereSQL = $where ? 'WHERE '.implode(' AND ',$where) : '';

$feedbackList = null;
if ($params) {
    $stmt = $db->prepare("
        SELECT f.id,f.rating,f.comment,f.submitted_at,
               s.name student, c.name course
        FROM feedback f
        JOIN students s ON s.id=f.student_id
        JOIN courses  c ON c.id=f.course_id
        $whereSQL
        ORDER BY f.submitted_at DESC");
    $stmt->bind_param($params, ...$values);
    $stmt->execute();
    $feedbackList = $stmt->get_result();
} else {
    $feedbackList = $db->query("
        SELECT f.id,f.rating,f.comment,f.submitted_at,
               s.name student, c.name course
        FROM feedback f
        JOIN students s ON s.id=f.student_id
        JOIN courses  c ON c.id=f.course_id
        ORDER BY f.submitted_at DESC");
}
$courses = $db->query("SELECT id,name,code FROM courses ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>All Feedback – EduFeedback Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css"/>
</head>
<body>
<?php include 'partials/admin_nav.php'; ?>
<div class="container fade-in">
  <div class="page-header">
    <h2>All Feedback</h2>
    <p>Browse and filter student feedback submissions</p>
  </div>

  <!-- Filters -->
  <form method="GET" style="display:flex;gap:12px;margin-bottom:24px;flex-wrap:wrap">
    <select name="course" style="width:auto;padding:9px 14px;background:var(--card);border:1px solid var(--border);border-radius:10px;color:var(--text);font-family:inherit;font-size:.88rem">
      <option value="">All Courses</option>
      <?php while($c=$courses->fetch_assoc()): ?>
      <option value="<?= $c['id'] ?>" <?= $filterCourse==$c['id']?'selected':'' ?>>
        <?= htmlspecialchars($c['code'].' – '.$c['name']) ?>
      </option>
      <?php endwhile; ?>
    </select>
    <select name="rating" style="width:auto;padding:9px 14px;background:var(--card);border:1px solid var(--border);border-radius:10px;color:var(--text);font-family:inherit;font-size:.88rem">
      <option value="">All Ratings</option>
      <?php for($i=5;$i>=1;$i--): ?>
      <option value="<?= $i ?>" <?= $filterRating==$i?'selected':'' ?>><?= $i ?> Star<?= $i>1?'s':'' ?></option>
      <?php endfor; ?>
    </select>
    <button type="submit" class="btn btn-primary" style="padding:9px 20px">Filter</button>
    <a href="feedback.php" class="btn" style="padding:9px 20px;background:var(--surface);color:var(--muted)">Reset</a>
  </form>

  <div class="table-wrap">
    <table>
      <thead><tr>
        <th>#</th><th>Student</th><th>Course</th>
        <th>Rating</th><th>Comment</th><th>Date</th>
      </tr></thead>
      <tbody>
        <?php $i=1; while ($r=$feedbackList->fetch_assoc()): ?>
        <tr>
          <td class="td-muted"><?= $i++ ?></td>
          <td><?= htmlspecialchars($r['student']) ?></td>
          <td><span class="badge badge-purple"><?= htmlspecialchars($r['course']) ?></span></td>
          <td style="color:var(--yellow)"><?= stars($r['rating']) ?></td>
          <td style="max-width:280px;color:var(--muted);font-size:.83rem;line-height:1.5"><?= nl2br(htmlspecialchars($r['comment'] ?? '—')) ?></td>
          <td class="td-muted"><?= date('M d, Y', strtotime($r['submitted_at'])) ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php $db->close(); ?>
</body>
</html>
