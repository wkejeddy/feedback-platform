<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
require_once '../config/db.php';
$page = 'analytics';
$db   = getDB();

// Rating distribution
$ratingDist = [];
for ($i=1;$i<=5;$i++) $ratingDist[$i]=0;
$res = $db->query("SELECT rating, COUNT(*) n FROM feedback GROUP BY rating");
while ($r=$res->fetch_assoc()) $ratingDist[$r['rating']] = (int)$r['n'];
$maxDist = max($ratingDist) ?: 1;

// Per-course analytics
$courseAnalytics = $db->query("
    SELECT c.name, c.code, c.instructor,
           COUNT(f.id) total,
           ROUND(AVG(f.rating),2) avg_r,
           SUM(f.rating=5) five_star,
           SUM(f.rating=1) one_star
    FROM courses c
    LEFT JOIN feedback f ON f.course_id=c.id
    GROUP BY c.id ORDER BY avg_r DESC");

// Monthly trend (last 6 months)
$trend = $db->query("
    SELECT DATE_FORMAT(MIN(submitted_at), '%b %Y') as month,
           COUNT(*) total, ROUND(AVG(rating),1) avg
    FROM feedback
    WHERE submitted_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY YEAR(submitted_at), MONTH(submitted_at)
    ORDER BY MIN(submitted_at)");

$trendRows = [];
while ($r=$trend->fetch_assoc()) $trendRows[] = $r;

// Top course
$top = $db->query("
    SELECT c.name, ROUND(AVG(f.rating),1) avg
    FROM feedback f JOIN courses c ON c.id=f.course_id
    GROUP BY c.id ORDER BY avg DESC LIMIT 1")->fetch_assoc();

$totalFeedback = $db->query("SELECT COUNT(*) c FROM feedback")->fetch_assoc()['c'];
$avgGlobal     = $db->query("SELECT ROUND(AVG(rating),2) a FROM feedback")->fetch_assoc()['a'] ?? 0;
$satisfaction  = $db->query("SELECT ROUND(COUNT(*)*100/(SELECT COUNT(*) FROM feedback),0) p FROM feedback WHERE rating>=4")->fetch_assoc()['p'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Analytics – EduFeedback Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css"/>
  <style>
    .analytics-grid { display:grid; grid-template-columns:1fr 1fr; gap:22px; margin-bottom:28px; }
    @media(max-width:700px){ .analytics-grid{grid-template-columns:1fr;} }
    .progress-bar { height:8px; background:var(--border); border-radius:100px; overflow:hidden; margin-top:6px; }
    .progress-fill { height:100%; border-radius:100px; background:linear-gradient(90deg,var(--accent1),var(--accent2)); }
    .trend-bar-wrap { display:flex; align-items:flex-end; gap:10px; height:120px; }
    .trend-bar-col { flex:1; display:flex; flex-direction:column; align-items:center; gap:4px; height:100%; justify-content:flex-end; }
    .trend-bar-fill { width:100%; border-radius:6px 6px 0 0; background:linear-gradient(180deg,var(--accent1),#4a42dd); min-height:4px; }
    .trend-bar-label { font-size:.7rem; color:var(--muted); white-space:nowrap; }
    .trend-bar-val   { font-size:.75rem; color:var(--text); font-weight:600; }
  </style>
</head>
<body>
<?php include 'partials/admin_nav.php'; ?>
<div class="container fade-in">
  <div class="page-header">
    <h2>Analytics</h2>
    <p>Deep-dive into feedback data and trends</p>
  </div>

  <!-- KPI Stats -->
  <div class="stats">
    <div class="stat"><div class="stat-label">Total Submissions</div><div class="stat-value c1"><?= $totalFeedback ?></div></div>
    <div class="stat"><div class="stat-label">Global Avg Rating</div><div class="stat-value cy"><?= $avgGlobal ?> ★</div></div>
    <div class="stat"><div class="stat-label">Satisfaction ≥4★</div><div class="stat-value cg"><?= $satisfaction ?>%</div></div>
    <div class="stat"><div class="stat-label">Top Course</div><div class="stat-value c2" style="font-size:1rem;padding-top:6px"><?= $top ? htmlspecialchars(mb_strimwidth($top['name'],0,20,'…')) : '—' ?></div></div>
  </div>

  <div class="analytics-grid">
    <!-- Rating Distribution -->
    <div class="card">
      <div class="section-title">Rating Distribution</div>
      <?php for($i=5;$i>=1;$i--):
        $pct = $maxDist ? round($ratingDist[$i]/$maxDist*100) : 0;
      ?>
      <div class="bar-row">
        <div class="bar-label"><?= $i ?> ★</div>
        <div class="bar-track"><div class="bar-fill" style="width:<?= $pct ?>%"></div></div>
        <div class="bar-count"><?= $ratingDist[$i] ?></div>
      </div>
      <?php endfor; ?>
    </div>

    <!-- Monthly Trend -->
    <div class="card">
      <div class="section-title">Monthly Submissions</div>
      <?php if ($trendRows): ?>
      <div class="trend-bar-wrap">
        <?php
        $maxT = max(array_column($trendRows,'total')) ?: 1;
        foreach ($trendRows as $t):
          $h = round($t['total']/$maxT*100);
        ?>
        <div class="trend-bar-col">
          <div class="trend-bar-val"><?= $t['total'] ?></div>
          <div class="trend-bar-fill" style="height:<?= $h ?>%"></div>
          <div class="trend-bar-label"><?= $t['month'] ?></div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php else: ?>
      <p style="color:var(--muted);font-size:.88rem">No data yet.</p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Per-course table -->
  <div class="section-title">Course-by-Course Breakdown</div>
  <div class="table-wrap">
    <table>
      <thead><tr>
        <th>Course</th><th>Instructor</th><th>Submissions</th>
        <th>Avg Rating</th><th>5★</th><th>1★</th><th>Satisfaction</th>
      </tr></thead>
      <tbody>
      <?php while ($c=$courseAnalytics->fetch_assoc()):
        $sat = $c['total'] ? round(($c['five_star']+0)/$c['total']*100) : 0;
      ?>
      <tr>
        <td>
          <span class="badge badge-purple"><?= htmlspecialchars($c['code']) ?></span>
          <div style="margin-top:4px;font-size:.88rem"><?= htmlspecialchars($c['name']) ?></div>
        </td>
        <td class="td-muted"><?= htmlspecialchars($c['instructor']) ?></td>
        <td><?= $c['total'] ?></td>
        <td style="color:var(--yellow)"><?= $c['avg_r']??'—' ?> ★</td>
        <td><span class="badge badge-green"><?= $c['five_star'] ?></span></td>
        <td><span class="badge badge-pink"><?= $c['one_star'] ?></span></td>
        <td>
          <div style="font-size:.82rem;margin-bottom:4px"><?= $sat ?>%</div>
          <div class="progress-bar" style="width:120px"><div class="progress-fill" style="width:<?= $sat ?>%"></div></div>
        </td>
      </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php $db->close(); ?>
</body>
</html>
