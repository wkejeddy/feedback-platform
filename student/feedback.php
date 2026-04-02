<?php
session_start();
if (!isset($_SESSION['student_id'])) { header('Location: login.php'); exit; }
require_once '../config/db.php';
$page='feedback';
$db=getDB();
$error=$success='';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $cid=(int)($_POST['course_id']??0);
    $rating=(int)($_POST['rating']??0);
    $comment=trim($_POST['comment']??'');
    if (!$cid||$rating<1||$rating>5) { $error='Please select a course and give a rating.'; }
    else {
        $sid=$_SESSION['student_id'];
        $s=$db->prepare("INSERT INTO feedback(student_id,course_id,rating,comment) VALUES(?,?,?,?)");
        $s->bind_param('iiis',$sid,$cid,$rating,$comment);
        $s->execute() ? $success='Feedback submitted successfully! 🎉' : $error='You already submitted feedback for this course.';
        $s->close();
    }
}

// Submitted course IDs
$submitted=[];
$r=$db->prepare("SELECT course_id FROM feedback WHERE student_id=?");
$r->bind_param('i',$_SESSION['student_id']); $r->execute();
$res=$r->get_result();
while($row=$res->fetch_assoc()) $submitted[]=$row['course_id'];
$r->close();

$courses=$db->query("SELECT id,name,code FROM courses ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Submit Feedback – EduFeedback</title>
  <link rel="stylesheet" href="../assets/css/style.css"/>
</head>
<body>
<?php include 'partials/student_nav.php'; ?>
<div class="container-sm fade-in">
  <div class="page-header"><h2>Submit Feedback</h2><p>Share your experience about a course</p></div>
  <?php if($error):   ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

  <div class="form-card">
    <form method="POST">
      <div class="field">
        <label>Select Course</label>
        <select name="course_id" required>
          <option value="">— Choose a course —</option>
          <?php while($c=$courses->fetch_assoc()):
            $done=in_array($c['id'],$submitted); ?>
          <option value="<?= $c['id'] ?>" <?= $done?'disabled':'' ?>>
            <?= htmlspecialchars($c['code'].' – '.$c['name']) ?><?= $done?' ✓ Submitted':'' ?>
          </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="field">
        <label>Your Rating</label>
        <div class="star-group">
          <?php for($i=5;$i>=1;$i--): ?>
          <input type="radio" name="rating" id="s<?=$i?>" value="<?=$i?>"/>
          <label for="s<?=$i?>">★</label>
          <?php endfor; ?>
        </div>
      </div>

      <div class="field">
        <label>Comment <span style="color:var(--muted)">(optional)</span></label>
        <textarea name="comment" placeholder="Share your thoughts about this course, the instructor, teaching style, difficulty..."></textarea>
      </div>

      <button type="submit" class="btn btn-secondary btn-block">Submit Feedback</button>
    </form>
  </div>
</div>
<?php $db->close(); ?>
</body>
</html>
