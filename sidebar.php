<?php
$current = basename($_SERVER['PHP_SELF']);
function navItem($file, $icon, $label, $current, $badge = '') {
    $active = ($current == $file) ? 'active' : '';
    $b = $badge ? "<span class='nav-badge'>$badge</span>" : '';
    echo "<a class='nav-item $active' href='$file'><span class='nav-icon'>$icon</span> $label $b</a>";
}
?>
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-logo">
      <div class="brand-icon">&#10052;</div>
      <div>
        <div class="brand-name">Resolve</div>
        <div class="brand-sub">Complaint System</div>
      </div>
    </div>
  </div>
  <span class="nav-section-label">Workspace</span>
  <?php navItem('dashboard.php','&#8862;','Dashboard',$current); ?>
  <?php navItem('manage_complaints.php','&#128203;','Complaints',$current); ?>
  <?php navItem('manage_departments.php','&#127970;','Departments',$current); ?>
  <?php navItem('manage_feedback.php','&#128172;','Feedback',$current); ?>
  <?php navItem('manage_users.php','&#128100;','Users',$current); ?>
  <?php navItem('manage_actions.php','&#9881;','Actions',$current); ?>
  <span class="nav-section-label" style="margin-top:0.5rem">System</span>
  <a class="nav-item" href="logout.php"><span class="nav-icon">&#8617;</span> Logout</a>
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
