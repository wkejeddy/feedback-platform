<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
require_once '../config/db.php';
$page = 'courses';
$db   = getDB();

$msg = $err = '';

// Add course
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='add') {
    $name = trim($_POST['name']??'');
    $code = trim($_POST['code']??'');
    $inst = trim($_POST['instructor']??'');
    $desc = trim($_POST['description']??'');
    if ($name && $code) {
        $s = $db->prepare("INSERT INTO courses(name,code,instructor,description) VALUES(?,?,?,?)");
        $s->bind_param('ssss',$name,$code,$inst,$desc);
        $s->execute() ? $msg='Course added successfully.' : $err='Course code already exists.';
        $s->close();
    } else { $err='Name and Code are required.'; }
}

// Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int)($_POST['delete_id'] ?? 0);
    if ($id) {
        $db->query("DELETE FROM courses WHERE id=$id");
        $msg = 'Course deleted.';
    }
}

$courses = $db->query("
    SELECT c.*, COUNT(f.id) fb
    FROM courses c LEFT JOIN feedback f ON f.course_id=c.id
    GROUP BY c.id ORDER BY c.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Courses – EduFeedback Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css"/>
</head>
<body>
<?php include 'partials/admin_nav.php'; ?>
<div class="container fade-in">
  <div class="page-header"><h2>Courses</h2><p>Manage available courses</p></div>
  <?php if($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <?php if($err): ?><div class="alert alert-error"><?= htmlspecialchars($err) ?></div><?php endif; ?>

  <div style="display:grid;grid-template-columns:340px 1fr;gap:24px">
    <!-- Add form -->
    <div class="form-card" style="height:fit-content">
      <div class="section-title">Add New Course</div>
      <form method="POST">
        <input type="hidden" name="action" value="add"/>
        <div class="field"><label>Course Name *</label><input type="text" name="name" required/></div>
        <div class="field"><label>Course Code *</label><input type="text" name="code" placeholder="e.g. CS101" required/></div>
        <div class="field"><label>Instructor</label><input type="text" name="instructor"/></div>
        <div class="field"><label>Description</label><textarea name="description" style="min-height:80px"></textarea></div>
        <button type="submit" class="btn btn-primary btn-block">Add Course</button>
      </form>
    </div>

    <!-- Table -->
    <div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Code</th><th>Name</th><th>Instructor</th><th>Feedback</th><th>Action</th></tr></thead>
          <tbody>
          <?php while($c=$courses->fetch_assoc()): ?>
          <tr>
            <td><span class="badge badge-purple"><?= htmlspecialchars($c['code']) ?></span></td>
            <td><?= htmlspecialchars($c['name']) ?></td>
            <td class="td-muted"><?= htmlspecialchars($c['instructor']??'—') ?></td>
            <td><span class="badge badge-green"><?= $c['fb'] ?></span></td>
            <td>
              <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this course?')">
                <input type="hidden" name="action" value="delete"/>
                <input type="hidden" name="delete_id" value="<?= $c['id'] ?>"/>
                <button type="submit" style="background:none;border:none;color:var(--accent2);font-size:.82rem;text-decoration:none;cursor:pointer;padding:0;font-family:inherit;">Delete</button>
              </form>
            </td>
          </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php $db->close(); ?>
</body>
</html>
