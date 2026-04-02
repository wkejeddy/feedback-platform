<?php $page = $page ?? ''; ?>
<nav>
  <div class="nav-brand">Edu<span style="color:var(--accent2)">Feedback</span></div>
  <div class="nav-links">
    <a href="feedback.php"        class="nav-link student-link <?= $page==='feedback'  ?'active':'' ?>">📝 Submit Feedback</a>
    <a href="view_feedback.php"   class="nav-link student-link <?= $page==='view'      ?'active':'' ?>">💬 My Feedback</a>
    <a href="ratings.php"         class="nav-link student-link <?= $page==='ratings'   ?'active':'' ?>">⭐ Ratings</a>
    <a href="profile.php"         class="nav-link student-link <?= $page==='profile'   ?'active':'' ?>">👤 Profile</a>
  </div>
  <div style="display:flex;align-items:center;gap:12px">
    <span style="font-size:.82rem;color:var(--muted)">🎓 <?= htmlspecialchars($_SESSION['student_name']) ?></span>
    <a href="logout.php" class="btn-logout">Logout</a>
  </div>
</nav>
