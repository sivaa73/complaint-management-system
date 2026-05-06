<?php
session_start();
include 'db.php';

$success = "";
$error   = "";

// Fetch departments for dropdown
$depts = mysqli_query($conn, "SELECT department_id, department_name FROM DEPARTMENT");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id       = $_POST['user_id'];
    $dept_id       = $_POST['department_id'];
    $complaint_type= mysqli_real_escape_string($conn, $_POST['complaint_type']);
    $description   = mysqli_real_escape_string($conn, $_POST['description']);
    $date          = date('Y-m-d');
    $status        = 'Open';

    if (empty($user_id) || empty($dept_id) || empty($complaint_type) || empty($description)) {
        $error = "Please fill in all fields.";
    } else {
        $sql = "INSERT INTO COMPLAINT (user_id, department_id, complaint_type, description, complaint_date, status)
                VALUES ('$user_id', '$dept_id', '$complaint_type', '$description', '$date', '$status')";
        if (mysqli_query($conn, $sql)) {
            $success = "Complaint submitted successfully!";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}

// Fetch users for dropdown (since no login yet)
$users = mysqli_query($conn, "SELECT user_id, user_name, role FROM USER");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Submit Complaint — Resolve</title>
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
  .brand-logo { display: flex; align-items: center; gap: 10px; }
  .brand-icon {
    width: 36px; height: 36px;
    background: linear-gradient(135deg, var(--royal-blue), var(--crystal-mid));
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
  }
  .brand-name {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 18px; font-weight: 700; color: #fff;
  }
  .brand-sub {
    font-size: 10px; color: var(--crystal-mid);
    letter-spacing: 0.08em; text-transform: uppercase; margin-top: 2px;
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
    font-size: 13.5px;
    cursor: pointer;
    border-left: 3px solid transparent;
    transition: all 0.22s ease;
    text-decoration: none;
  }
  .nav-item:hover { color: #fff; background: rgba(178,235,242,0.07); border-left-color: var(--crystal-mid); }
  .nav-item.active { color: #fff; background: rgba(65,105,225,0.25); border-left-color: var(--crystal); font-weight: 500; }
  .nav-icon { font-size: 15px; width: 18px; text-align: center; }
  .nav-badge {
    margin-left: auto; background: var(--royal-blue);
    color: #fff; font-size: 10px; font-weight: 600;
    padding: 1px 7px; border-radius: 20px;
  }
  .sidebar-footer {
    margin-top: auto; padding: 1rem 1.4rem 0;
    border-top: 1px solid rgba(178,235,242,0.1);
  }
  .user-pill { display: flex; align-items: center; gap: 10px; padding: 0.6rem 0; }
  .user-avatar {
    width: 34px; height: 34px;
    background: linear-gradient(135deg, var(--royal-blue), var(--crystal-mid));
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700; color: #fff; flex-shrink: 0;
  }
  .user-name { font-size: 13px; font-weight: 500; color: #fff; }
  .user-role { font-size: 11px; color: var(--crystal-mid); }

  /* ── MAIN ── */
  .main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; }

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
    font-size: 22px; font-weight: 700; color: var(--navy); letter-spacing: -0.5px;
  }
  .btn-back {
    margin-left: auto;
    display: flex; align-items: center; gap: 6px;
    background: transparent;
    border: 1px solid var(--border);
    border-radius: 30px; padding: 7px 16px;
    font-size: 13px; color: var(--text-muted);
    cursor: pointer; text-decoration: none;
    transition: all 0.2s;
  }
  .btn-back:hover { border-color: var(--crystal-mid); color: var(--navy); background: rgba(178,235,242,0.1); }

  /* ── CONTENT ── */
  .content { padding: 2rem; display: flex; justify-content: center; }

  /* ── FORM CARD ── */
  .form-wrapper {
    width: 100%; max-width: 680px;
    animation: fadeSlideUp 0.4s ease both;
  }

  .form-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 24px rgba(0,35,102,0.07);
  }

  .form-card-header {
    background: linear-gradient(135deg, var(--navy) 0%, var(--mid-blue) 100%);
    padding: 1.75rem 2rem;
    position: relative; overflow: hidden;
  }
  .form-card-header::before {
    content: '❄️';
    position: absolute; right: 1.5rem; top: 50%;
    transform: translateY(-50%);
    font-size: 56px; opacity: 0.12;
  }
  .form-card-header h2 {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 20px; font-weight: 700; color: #fff;
    letter-spacing: -0.3px;
  }
  .form-card-header p {
    font-size: 13px; color: var(--crystal-mid); margin-top: 4px;
  }

  .form-body { padding: 2rem; }

  /* Alert messages */
  .alert {
    border-radius: 10px; padding: 0.85rem 1rem;
    font-size: 13px; margin-bottom: 1.5rem;
    display: flex; align-items: center; gap: 8px;
    animation: fadeSlideUp 0.3s ease both;
  }
  .alert-success {
    background: rgba(34,197,94,0.08);
    border: 1px solid rgba(34,197,94,0.25);
    color: #15803d;
  }
  .alert-error {
    background: rgba(239,68,68,0.08);
    border: 1px solid rgba(239,68,68,0.2);
    color: #dc2626;
  }

  /* Form grid */
  .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
  .form-group { display: flex; flex-direction: column; gap: 6px; }
  .form-group.full { grid-column: 1 / -1; }

  label {
    font-size: 12px; font-weight: 600;
    color: var(--text-muted);
    letter-spacing: 0.05em; text-transform: uppercase;
  }

  input, select, textarea {
    font-family: 'DM Sans', sans-serif;
    font-size: 14px; color: var(--text-dark);
    background: var(--ice-white);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 10px 14px;
    outline: none;
    transition: border 0.2s, box-shadow 0.2s, background 0.2s;
    width: 100%;
  }
  input:focus, select:focus, textarea:focus {
    border-color: var(--crystal-mid);
    box-shadow: 0 0 0 3px rgba(127,216,232,0.18);
    background: #fff;
  }
  textarea { resize: vertical; min-height: 110px; }

  /* Complaint type pills */
  .type-pills {
    display: flex; flex-wrap: wrap; gap: 8px;
  }
  .type-pill {
    padding: 6px 14px;
    border: 1px solid var(--border);
    border-radius: 20px;
    font-size: 12px; font-weight: 500;
    color: var(--text-muted);
    cursor: pointer;
    background: var(--ice-white);
    transition: all 0.2s;
    user-select: none;
  }
  .type-pill:hover { border-color: var(--crystal-mid); color: var(--royal-blue); background: rgba(178,235,242,0.12); }
  .type-pill.selected {
    background: var(--royal-blue);
    border-color: var(--royal-blue);
    color: #fff;
    box-shadow: 0 3px 10px rgba(65,105,225,0.3);
  }
  #complaint_type { display: none; }

  /* Submit button */
  .btn-submit {
    width: 100%;
    background: linear-gradient(135deg, var(--royal-blue), var(--mid-blue));
    color: #fff;
    border: none; border-radius: 12px;
    padding: 13px;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 15px; font-weight: 600;
    cursor: pointer;
    margin-top: 1.75rem;
    transition: transform 0.2s, box-shadow 0.2s, opacity 0.2s;
    box-shadow: 0 4px 16px rgba(65,105,225,0.35);
    letter-spacing: 0.01em;
  }
  .btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(65,105,225,0.45);
  }
  .btn-submit:active { transform: translateY(0); }

  /* Divider */
  .form-divider {
    height: 1px; background: var(--border);
    margin: 1.5rem 0;
  }

  /* Section label inside form */
  .form-section-label {
    font-size: 11px; font-weight: 600;
    color: var(--text-muted);
    letter-spacing: 0.1em; text-transform: uppercase;
    margin-bottom: 0.75rem;
  }

  @keyframes fadeSlideUp {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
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
  <a class="nav-item" href="dashboard.php"><span class="nav-icon">⊞</span> Dashboard</a>
  <a class="nav-item active" href="#"><span class="nav-icon">📋</span> Complaints</a>
  <a class="nav-item" href="#"><span class="nav-icon">🏢</span> Departments</a>
  <a class="nav-item" href="#"><span class="nav-icon">💬</span> Feedback</a>
  <a class="nav-item" href="#"><span class="nav-icon">👤</span> Students</a>

  <span class="nav-section-label" style="margin-top:0.5rem">System</span>
  <a class="nav-item" href="#"><span class="nav-icon">⚙️</span> Settings</a>
  <a class="nav-item" href="logout.php"><span class="nav-icon">↩</span> Logout</a>

  <div class="sidebar-footer">
    <div class="user-pill">
      <div class="user-avatar">AD</div>
      <div>
        <div class="user-name">Admin</div>
        <div class="user-role">Grievance Admin</div>
      </div>
    </div>
  </div>
</aside>

<!-- ── MAIN ── -->
<div class="main">

  <div class="topbar">
    <div>
      <div class="page-label">Complaints</div>
      <div class="page-title">New Complaint</div>
    </div>
    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>
  </div>

  <div class="content">
    <div class="form-wrapper">

      <div class="form-card">
        <div class="form-card-header">
          <h2>Submit a Complaint</h2>
          <p>Fill in the details below. We'll assign it to the right department.</p>
        </div>

        <div class="form-body">

          <?php if ($success): ?>
            <div class="alert alert-success">✅ <?= $success ?> <a href="dashboard.php" style="margin-left:auto;color:#15803d;font-weight:500">View Dashboard →</a></div>
          <?php endif; ?>
          <?php if ($error): ?>
            <div class="alert alert-error">⚠️ <?= $error ?></div>
          <?php endif; ?>

          <form method="POST">

            <div class="form-grid">

              <!-- User -->
              <div class="form-group">
                <label>Submitted By</label>
                <select name="user_id" required>
                  <option value="">— Select User —</option>
                  <?php mysqli_data_seek($users, 0); while ($u = mysqli_fetch_assoc($users)): ?>
                    <option value="<?= $u['user_id'] ?>"><?= htmlspecialchars($u['user_name']) ?> (<?= $u['role'] ?>)</option>
                  <?php endwhile; ?>
                </select>
              </div>

              <!-- Department -->
              <div class="form-group">
                <label>Department</label>
                <select name="department_id" required>
                  <option value="">— Select Department —</option>
                  <?php mysqli_data_seek($depts, 0); while ($d = mysqli_fetch_assoc($depts)): ?>
                    <option value="<?= $d['department_id'] ?>"><?= htmlspecialchars($d['department_name']) ?></option>
                  <?php endwhile; ?>
                </select>
              </div>

            </div>

            <div class="form-divider"></div>

            <!-- Complaint Type Pills -->
            <div class="form-group full" style="margin-bottom:1.25rem">
              <div class="form-section-label">Complaint Type</div>
              <div class="type-pills">
                <?php
                  $types = ['Network Issue','Office Issue','Facility Issue','Academic Issue','Hostel Issue','Transport Issue','Other'];
                  foreach ($types as $t):
                ?>
                  <div class="type-pill" onclick="selectType(this, '<?= $t ?>')"><?= $t ?></div>
                <?php endforeach; ?>
              </div>
              <input type="hidden" name="complaint_type" id="complaint_type">
            </div>

            <!-- Description -->
            <div class="form-group full">
              <label>Description</label>
              <textarea name="description" placeholder="Describe the issue in detail — what happened, when, and where..." required></textarea>
            </div>

            <button type="submit" class="btn-submit">Submit Complaint →</button>

          </form>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
  function selectType(el, value) {
    document.querySelectorAll('.type-pill').forEach(p => p.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('complaint_type').value = value;
  }
</script>
</body>
</html>