<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
require_once '../config/db.php';
$page = 'students';
$db   = getDB();

$students = $db->query("
    SELECT s.id, s.name, s.email, s.student_id, s.department, s.created_at,
           COUNT(f.id) submissions
    FROM students s
    LEFT JOIN feedback f ON f.student_id=s.id
    GROUP BY s.id ORDER BY s.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Students – EduFeedback Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css"/>
</head>
<body>
<?php include 'partials/admin_nav.php'; ?>
<div class="container fade-in">
  <div class="page-header"><h2>Students</h2><p>All registered students and their activity</p></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Student ID</th><th>Department</th><th>Feedback</th><th>Joined</th></tr></thead>
      <tbody>
      <?php $i=1; while($s=$students->fetch_assoc()): ?>
      <tr>
        <td class="td-muted"><?= $i++ ?></td>
        <td style="font-weight:600"><?= htmlspecialchars($s['name']) ?></td>
        <td class="td-muted"><?= htmlspecialchars($s['email']) ?></td>
        <td><span class="badge badge-purple"><?= htmlspecialchars($s['student_id']??'—') ?></span></td>
        <td class="td-muted"><?= htmlspecialchars($s['department']??'—') ?></td>
        <td><span class="badge badge-green"><?= $s['submissions'] ?></span></td>
        <td class="td-muted"><?= date('M d, Y',strtotime($s['created_at'])) ?></td>
      </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php $db->close(); ?>
</body>
</html>
