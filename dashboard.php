<?php
session_start();
include 'db.php';

// Fetch complaint counts
$total      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM COMPLAINT"))['c'];
$open       = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM COMPLAINT WHERE status='Open'"))['c'];
$inprogress = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM COMPLAINT WHERE status='In Progress'"))['c'];
$resolved   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM COMPLAINT WHERE status='Resolved'"))['c'];
$avg_rating = mysqli_fetch_assoc(mysqli_query($conn, "SELECT ROUND(AVG(rating),1) AS avg FROM FEEDBACK"))['avg'];

// Fetch recent complaints with user + department name
$complaints = mysqli_query($conn, "
    SELECT C.complaint_id, C.complaint_type, C.description, C.status, C.complaint_date,
           U.user_name, D.department_name
    FROM COMPLAINT C
    JOIN USER U ON C.user_id = U.user_id
    JOIN DEPARTMENT D ON C.department_id = D.department_id
    ORDER BY C.complaint_date DESC
    LIMIT 10
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Complaint Overview — Resolve</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
<style>
  :root {
    --ice-white:   #f0f8ff;
    --royal-blue:  #4169e1;
    --navy:        #002366;
    --crystal:     #b2ebf2;
    --crystal-mid: #7fd8e8;
    --mid-blue:    #1a3a8f;
    --text-dark:   #0a1628;
    --text-muted:  #5a7299;
    --card-bg:     #ffffff;
    --border:      #d6eef8;
    --sidebar-w:   220px;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--ice-white);
    color: var(--text-dark);
    display: flex;
    min-height: 100vh;
    overflow-x: hidden;
  }

  /* ── SIDEBAR ── */
  .sidebar {
    width: var(--sidebar-w);
    background: var(--navy);
    min-height: 100vh;
    position: fixed;
    top: 0; left: 0;
    display: flex;
    flex-direction: column;
    padding: 0 0 2rem;
    z-index: 100;
    box-shadow: 4px 0 24px rgba(0,35,102,0.18);
  }

  .sidebar-brand {
    padding: 1.5rem 1.4rem 1rem;
    border-bottom: 1px solid rgba(178,235,242,0.12);
    margin-bottom: 0.5rem;
  }
  .brand-logo {
    display: flex; align-items: center; gap: 10px;
  }
  .brand-icon {
    width: 36px; height: 36px;
    background: linear-gradient(135deg, var(--royal-blue), var(--crystal-mid));
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
  }
  .brand-name {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 18px; font-weight: 700;
    color: #fff;
    letter-spacing: -0.3px;
  }
  .brand-sub {
    font-size: 10px; color: var(--crystal-mid);
    letter-spacing: 0.08em; text-transform: uppercase;
    margin-top: 2px;
  }

  .nav-section-label {
    font-size: 10px; font-weight: 600;
    color: rgba(178,235,242,0.45);
    letter-spacing: 0.12em; text-transform: uppercase;
    padding: 1rem 1.4rem 0.4rem;
  }

  .nav-item {
    display: flex; align-items: center; gap: 10px;
    padding: 0.6rem 1.4rem;
    color: rgba(255,255,255,0.6);
    font-size: 13.5px; font-weight: 400;
    cursor: pointer;
    border-left: 3px solid transparent;
    transition: all 0.22s ease;
    text-decoration: none;
    position: relative;
  }
  .nav-item:hover {
    color: #fff;
    background: rgba(178,235,242,0.07);
    border-left-color: var(--crystal-mid);
  }
  .nav-item.active {
    color: #fff;
    background: rgba(65,105,225,0.25);
    border-left-color: var(--crystal);
    font-weight: 500;
  }
  .nav-icon { font-size: 15px; width: 18px; text-align: center; }
  .nav-badge {
    margin-left: auto;
    background: var(--royal-blue);
    color: #fff;
    font-size: 10px; font-weight: 600;
    padding: 1px 7px;
    border-radius: 20px;
  }

  .sidebar-footer {
    margin-top: auto;
    padding: 1rem 1.4rem 0;
    border-top: 1px solid rgba(178,235,242,0.1);
  }
  .user-pill {
    display: flex; align-items: center; gap: 10px;
    padding: 0.6rem 0;
  }
  .user-avatar {
    width: 34px; height: 34px;
    background: linear-gradient(135deg, var(--royal-blue), var(--crystal-mid));
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700; color: #fff;
    flex-shrink: 0;
  }
  .user-name { font-size: 13px; font-weight: 500; color: #fff; }
  .user-role { font-size: 11px; color: var(--crystal-mid); }

  /* ── MAIN ── */
  .main {
    margin-left: var(--sidebar-w);
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  /* ── TOPBAR ── */
  .topbar {
    background: rgba(240,248,255,0.85);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--border);
    padding: 0.85rem 2rem;
    display: flex; align-items: center; gap: 1rem;
    position: sticky; top: 0; z-index: 50;
  }
  .page-label { font-size: 11px; color: var(--text-muted); letter-spacing: 0.05em; text-transform: uppercase; }
  .page-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 22px; font-weight: 700;
    color: var(--navy);
    letter-spacing: -0.5px;
    margin-top: 1px;
  }
  .search-bar {
    margin-left: auto;
    display: flex; align-items: center; gap: 8px;
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 30px;
    padding: 6px 14px;
    font-size: 13px; color: var(--text-muted);
    transition: border 0.2s, box-shadow 0.2s;
    min-width: 220px;
  }
  .search-bar:focus-within {
    border-color: var(--crystal-mid);
    box-shadow: 0 0 0 3px rgba(127,216,232,0.18);
  }
  .search-bar input {
    border: none; outline: none; background: transparent;
    font-size: 13px; color: var(--text-dark); width: 100%;
  }
  .btn-new {
    display: flex; align-items: center; gap: 6px;
    background: var(--royal-blue);
    color: #fff;
    border: none; border-radius: 30px;
    padding: 8px 18px;
    font-size: 13px; font-weight: 600;
    cursor: pointer;
    transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
    white-space: nowrap;
    box-shadow: 0 4px 14px rgba(65,105,225,0.3);
  }
  .btn-new:hover {
    background: var(--mid-blue);
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(65,105,225,0.4);
  }
  .btn-new:active { transform: translateY(0); }

  /* ── CONTENT ── */
  .content { padding: 2rem; }

  /* ── STAT CARDS ── */
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin-bottom: 2rem;
  }

  .stat-card {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 1.25rem 1.4rem;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    transition: transform 0.25s cubic-bezier(.34,1.56,.64,1),
                box-shadow 0.25s ease,
                border-color 0.25s ease;
  }
  .stat-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--royal-blue), var(--crystal-mid));
    opacity: 0;
    transition: opacity 0.25s ease;
  }
  .stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(0,35,102,0.12);
    border-color: var(--crystal-mid);
  }
  .stat-card:hover::before { opacity: 1; }
  .stat-card.active {
    border-color: var(--royal-blue);
    box-shadow: 0 0 0 3px rgba(65,105,225,0.12), 0 8px 24px rgba(65,105,225,0.15);
  }
  .stat-card.active::before { opacity: 1; }

  .stat-top {
    display: flex; align-items: flex-start; justify-content: space-between;
    margin-bottom: 0.75rem;
  }
  .stat-icon {
    width: 36px; height: 36px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px;
  }
  .stat-icon.blue   { background: rgba(65,105,225,0.1); }
  .stat-icon.cyan   { background: rgba(127,216,232,0.18); }
  .stat-icon.green  { background: rgba(34,197,94,0.1); }
  .stat-icon.amber  { background: rgba(251,191,36,0.12); }
  .stat-delta {
    font-size: 11px; color: var(--text-muted);
    background: var(--ice-white);
    padding: 2px 8px; border-radius: 20px;
    border: 1px solid var(--border);
  }
  .stat-label {
    font-size: 10px; font-weight: 600;
    letter-spacing: 0.1em; text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 4px;
  }
  .stat-value {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 30px; font-weight: 700;
    color: var(--navy);
    letter-spacing: -1px;
    line-height: 1;
  }

  /* ── COMPLAINTS TABLE SECTION ── */
  .section-header {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 1rem;
  }
  .section-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 16px; font-weight: 600; color: var(--navy);
  }
  .section-sub { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
  .filter-row { display: flex; gap: 8px; }
  .filter-select {
    font-size: 12px; color: var(--text-muted);
    border: 1px solid var(--border);
    border-radius: 8px; padding: 5px 10px;
    background: #fff; outline: none; cursor: pointer;
    transition: border 0.2s;
  }
  .filter-select:focus { border-color: var(--crystal-mid); }

  /* ── COMPLAINT CARDS ── */
  .complaints-list { display: flex; flex-direction: column; gap: 10px; }

  .complaint-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 1rem 1.25rem;
    display: flex; align-items: center; gap: 1rem;
    cursor: pointer;
    transition: transform 0.22s cubic-bezier(.34,1.56,.64,1),
                box-shadow 0.22s ease,
                border-color 0.22s ease;
    position: relative;
    overflow: hidden;
  }
  .complaint-card::after {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 4px;
    border-radius: 4px 0 0 4px;
    background: var(--border);
    transition: background 0.22s, width 0.22s;
  }
  .complaint-card:hover {
    transform: translateX(4px);
    box-shadow: 0 6px 20px rgba(0,35,102,0.09);
    border-color: var(--crystal-mid);
  }
  .complaint-card:hover::after { background: var(--royal-blue); width: 5px; }

  .complaint-id {
    font-size: 11px; color: var(--text-muted);
    font-family: monospace; white-space: nowrap;
  }
  .complaint-body { flex: 1; min-width: 0; }
  .complaint-title {
    font-size: 14px; font-weight: 500; color: var(--text-dark);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
  }
  .complaint-desc {
    font-size: 12px; color: var(--text-muted);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    margin-top: 2px;
  }
  .complaint-dept {
    font-size: 11px; color: var(--royal-blue);
    margin-top: 4px;
    display: flex; align-items: center; gap: 4px;
  }

  .complaint-meta {
    display: flex; flex-direction: column; align-items: flex-end; gap: 6px;
    flex-shrink: 0;
  }
  .status-badge {
    font-size: 10px; font-weight: 600;
    padding: 3px 10px; border-radius: 20px;
    letter-spacing: 0.04em; text-transform: uppercase;
    white-space: nowrap;
  }
  .status-open       { background: rgba(239,68,68,0.1);  color: #dc2626; }
  .status-inprogress { background: rgba(65,105,225,0.1); color: var(--royal-blue); }
  .status-resolved   { background: rgba(34,197,94,0.1);  color: #16a34a; }

  .complaint-date { font-size: 11px; color: var(--text-muted); }

  .user-chip {
    display: flex; align-items: center; gap: 5px;
    font-size: 11px; color: var(--text-muted);
  }
  .user-dot {
    width: 20px; height: 20px;
    background: linear-gradient(135deg, var(--royal-blue), var(--crystal-mid));
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 8px; font-weight: 700; color: #fff;
  }

  /* ── EMPTY STATE ── */
  .empty-state {
    text-align: center; padding: 3rem;
    color: var(--text-muted); font-size: 14px;
  }

  /* ── ANIMATIONS ── */
  @keyframes fadeSlideUp {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .stat-card { animation: fadeSlideUp 0.4s ease both; }
  .stat-card:nth-child(1) { animation-delay: 0.05s; }
  .stat-card:nth-child(2) { animation-delay: 0.10s; }
  .stat-card:nth-child(3) { animation-delay: 0.15s; }
  .stat-card:nth-child(4) { animation-delay: 0.20s; }

  .complaint-card { animation: fadeSlideUp 0.35s ease both; }
  <?php for($i=1;$i<=10;$i++): ?>
  .complaint-card:nth-child(<?= $i ?>) { animation-delay: <?= 0.1 + $i*0.05 ?>s; }
  <?php endfor; ?>

  /* ── CRYSTAL SHIMMER on sidebar ── */
  @keyframes shimmer {
    0%   { background-position: -200% center; }
    100% { background-position:  200% center; }
  }
  .nav-item.active .nav-icon {
    background: linear-gradient(90deg, var(--crystal), #fff, var(--crystal));
    background-size: 200%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: shimmer 2.5s linear infinite;
  }

  @media (max-width: 900px) {
    .stats-grid { grid-template-columns: repeat(2,1fr); }
  }
</style>
</head>
<body>

<!-- ── SIDEBAR ── -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-logo">
      <div class="brand-icon">❄️</div>
      <div>
        <div class="brand-name">Resolve</div>
        <div class="brand-sub">Complaint System</div>
      </div>
    </div>
  </div>

  <span class="nav-section-label">Workspace</span>
  <a class="nav-item active" href="dashboard.php">
    <span class="nav-icon">⊞</span> Dashboard
  </a>
  <a class="nav-item" href="manage_complaints.php">
    <span class="nav-icon">📋</span> Complaints
    <span class="nav-badge"><?= $open ?></span>
  </a>
  <a class="nav-item" href="manage_departments.php">
    <span class="nav-icon">🏢</span> Departments
  </a>
  <a class="nav-item" href="manage_feedback.php">
    <span class="nav-icon">💬</span> Feedback
  </a>
  <a class="nav-item" href="manage_users.php">
    <span class="nav-icon">👤</span> Users
  </a>
  <a class="nav-item" href="manage_actions.php">
    <span class="nav-icon">⚙️</span> Actions
  </a>

  <span class="nav-section-label" style="margin-top:0.5rem">System</span>
  <a class="nav-item" href="logout.php">
    <span class="nav-icon">↩</span> Logout
  </a>

  <div class="sidebar-footer">
    <div class="user-pill">
      <div class="user-avatar">AD</div>
      <div>
        <div class="user-name"><?= isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Admin' ?></div>
        <div class="user-role"><?= isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role']) : 'Grievance Admin' ?></div>
      </div>
    </div>
  </div>
</aside>

<!-- ── MAIN ── -->
<div class="main">

  <!-- TOPBAR -->
  <div class="topbar">
    <div>
      <div class="page-label">Dashboard</div>
      <div class="page-title">Complaint Overview</div>
    </div>
    <div class="search-bar">
      <span>🔍</span>
      <input type="text" placeholder="Search complaints, students, IDs...">
    </div>
    <a href="submit_complaint.php" class="btn-new">+ New Complaint</a>
  </div>

  <!-- CONTENT -->
  <div class="content">

    <!-- STAT CARDS -->
    <div class="stats-grid">
      <div class="stat-card" onclick="filterComplaints('all')" id="card-all">
        <div class="stat-top">
          <div class="stat-icon blue">📨</div>
          <span class="stat-delta">total</span>
        </div>
        <div class="stat-label">Submitted</div>
        <div class="stat-value"><?= $total ?></div>
      </div>

      <div class="stat-card" onclick="filterComplaints('In Progress')" id="card-inprogress">
        <div class="stat-top">
          <div class="stat-icon cyan">🔄</div>
          <span class="stat-delta"><?= $inprogress ?> active</span>
        </div>
        <div class="stat-label">In Progress</div>
        <div class="stat-value"><?= $inprogress ?></div>
      </div>

      <div class="stat-card" onclick="filterComplaints('Resolved')" id="card-resolved">
        <div class="stat-top">
          <div class="stat-icon green">✅</div>
          <span class="stat-delta"><?= $resolved > 0 ? round($resolved/$total*100) : 0 ?>% rate</span>
        </div>
        <div class="stat-label">Resolved</div>
        <div class="stat-value"><?= $resolved ?></div>
      </div>

      <div class="stat-card" onclick="filterComplaints('Open')" id="card-open">
        <div class="stat-top">
          <div class="stat-icon amber">⭐</div>
          <span class="stat-delta">out of 5.0</span>
        </div>
        <div class="stat-label">Avg. Feedback</div>
        <div class="stat-value"><?= $avg_rating ?? '—' ?></div>
      </div>
    </div>

    <!-- COMPLAINTS LIST -->
    <div class="section-header">
      <div>
        <div class="section-title" id="section-title">All Complaints</div>
        <div class="section-sub" id="section-sub">Showing all recent complaints</div>
      </div>
      <div class="filter-row">
        <select class="filter-select" id="dept-filter" onchange="applyFilters()">
          <option value="">All Departments</option>
          <option>IT Support</option>
          <option>Administration</option>
          <option>Maintenance</option>
          <option>Student Services</option>
        </select>
        <select class="filter-select" id="status-filter" onchange="applyFilters()">
          <option value="">All Statuses</option>
          <option>Open</option>
          <option>In Progress</option>
          <option>Resolved</option>
        </select>
      </div>
    </div>

    <div class="complaints-list" id="complaints-list">
      <?php if (mysqli_num_rows($complaints) > 0): ?>
        <?php while ($c = mysqli_fetch_assoc($complaints)): ?>
          <?php
            if ($c['status'] == 'Open') {
              $statusClass = 'status-open';
          } elseif ($c['status'] == 'In Progress') {
              $statusClass = 'status-inprogress';
          } elseif ($c['status'] == 'Resolved') {
              $statusClass = 'status-resolved';
          } else {
              $statusClass = 'status-open';
          }
            $date = date('d M', strtotime($c['complaint_date']));
          ?>
          <div class="complaint-card"
               data-status="<?= htmlspecialchars($c['status']) ?>"
               data-dept="<?= htmlspecialchars($c['department_name']) ?>"
               onclick="window.location='view_complaint.php?id=<?= $c['complaint_id'] ?>'">
            <div class="complaint-id">CMP-<?= $c['complaint_id'] ?></div>
            <div class="complaint-body">
              <div class="complaint-title"><?= htmlspecialchars($c['complaint_type']) ?></div>
              <div class="complaint-desc"><?= htmlspecialchars($c['description']) ?></div>
              <div class="complaint-dept">🏢 <?= htmlspecialchars($c['department_name']) ?></div>
            </div>
            <div class="complaint-meta">
              <span class="status-badge <?= $statusClass ?>"><?= $c['status'] ?></span>
              <div class="user-chip">
                <div class="user-dot"><?= $initials ?></div>
                <?= htmlspecialchars($c['user_name']) ?>
              </div>
              <div class="complaint-date"><?= $date ?></div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="empty-state">
          ❄️ No complaints found. All is calm.
        </div>
      <?php endif; ?>
    </div>

  </div><!-- /content -->
</div><!-- /main -->

<script>
  let activeStatus = '';

  function filterComplaints(status) {
    activeStatus = (activeStatus === status) ? '' : status;
    document.getElementById('status-filter').value = (activeStatus === 'all' || activeStatus === '') ? '' : activeStatus;
    applyFilters();

    // Update section title
    const titles = {
      '': 'All Complaints', 'all': 'All Complaints',
      'Open': 'Open Complaints', 'In Progress': 'In Progress Complaints', 'Resolved': 'Resolved Complaints'
    };
    document.getElementById('section-title').textContent = titles[activeStatus] || 'All Complaints';

    // Highlight active card
    ['all','inprogress','resolved','open'].forEach(k => {
      document.getElementById('card-'+k)?.classList.remove('active');
    });
    const map = {'':'','all':'all','In Progress':'inprogress','Resolved':'resolved','Open':'open'};
    if (map[activeStatus]) document.getElementById('card-'+map[activeStatus])?.classList.add('active');
  }

  function applyFilters() {
    const dept   = document.getElementById('dept-filter').value.toLowerCase();
    const status = document.getElementById('status-filter').value.toLowerCase();
    document.querySelectorAll('.complaint-card').forEach(card => {
      const cDept   = card.dataset.dept.toLowerCase();
      const cStatus = card.dataset.status.toLowerCase();
      const matchD  = !dept   || cDept.includes(dept);
      const matchS  = !status || cStatus === status;
      card.style.display = (matchD && matchS) ? 'flex' : 'none';
    });
  }
</script>
</body>
</html>
