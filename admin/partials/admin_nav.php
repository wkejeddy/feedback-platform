<?php
// partials/admin_nav.php
$page = $page ?? '';
?>
<nav>
  <div class="nav-brand">Edu<span>Feedback</span></div>
  <div class="nav-links">
    <a href="dashboard.php"  class="nav-link <?= $page==='dashboard'  ? 'active':'' ?>">📊 Dashboard</a>
    <a href="feedback.php"   class="nav-link <?= $page==='feedback'   ? 'active':'' ?>">💬 Feedback</a>
    <a href="analytics.php"  class="nav-link <?= $page==='analytics'  ? 'active':'' ?>">📈 Analytics</a>
    <a href="courses.php"    class="nav-link <?= $page==='courses'    ? 'active':'' ?>">📚 Courses</a>
    <a href="students.php"   class="nav-link <?= $page==='students'   ? 'active':'' ?>">👥 Students</a>
  </div>
  <div style="display:flex;align-items:center;gap:12px">
    <span style="font-size:.82rem;color:var(--muted)">👋 <?= htmlspecialchars($_SESSION['admin_name']) ?></span>
    <a href="logout.php" class="btn-logout">Logout</a>
  </div>
</nav>
