<?php
session_start();
include 'db.php';
$msg = $err = '';

if (isset($_POST['action'])) {
    if ($_POST['action'] == 'insert') {
        $uid  = (int)$_POST['user_id'];
        $did  = (int)$_POST['department_id'];
        $type = mysqli_real_escape_string($conn, $_POST['complaint_type']);
        $desc = mysqli_real_escape_string($conn, $_POST['description']);
        $date = date('Y-m-d');
        $stat = mysqli_real_escape_string($conn, $_POST['status']);
        if (mysqli_query($conn, "INSERT INTO COMPLAINT (user_id,department_id,complaint_type,description,complaint_date,status) VALUES ($uid,$did,'$type','$desc','$date','$stat')"))
            $msg = "Complaint added!";
        else $err = mysqli_error($conn);
    }
    if ($_POST['action'] == 'update') {
        $id   = (int)$_POST['complaint_id'];
        $uid  = (int)$_POST['user_id'];
        $did  = (int)$_POST['department_id'];
        $type = mysqli_real_escape_string($conn, $_POST['complaint_type']);
        $desc = mysqli_real_escape_string($conn, $_POST['description']);
        $stat = mysqli_real_escape_string($conn, $_POST['status']);
        if (mysqli_query($conn, "UPDATE COMPLAINT SET user_id=$uid,department_id=$did,complaint_type='$type',description='$desc',status='$stat' WHERE complaint_id=$id"))
            $msg = "Complaint updated!";
        else $err = mysqli_error($conn);
    }
    if ($_POST['action'] == 'delete') {
        $id = (int)$_POST['complaint_id'];
        if (mysqli_query($conn, "DELETE FROM COMPLAINT WHERE complaint_id=$id"))
            $msg = "Complaint deleted.";
        else $err = "Cannot delete — actions or feedback may be linked.";
    }
}

$complaints = mysqli_query($conn, "SELECT C.*,U.user_name,D.department_name FROM COMPLAINT C JOIN USER U ON C.user_id=U.user_id JOIN DEPARTMENT D ON C.department_id=D.department_id ORDER BY C.complaint_date DESC");
$users = mysqli_query($conn, "SELECT user_id,user_name FROM USER");
$depts = mysqli_query($conn, "SELECT department_id,department_name FROM DEPARTMENT");

// Build JS arrays
$usersArr = []; $uRes = mysqli_query($conn,"SELECT user_id,user_name FROM USER");
while($u=mysqli_fetch_assoc($uRes)) $usersArr[] = $u;
$deptsArr = []; $dRes = mysqli_query($conn,"SELECT department_id,department_name FROM DEPARTMENT");
while($d=mysqli_fetch_assoc($dRes)) $deptsArr[] = $d;
?>
<!DOCTYPE html><html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Manage Complaints — Resolve</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main">
  <div class="topbar">
    <div><div class="page-label">Admin</div><div class="page-title">Manage Complaints</div></div>
    <button class="btn btn-primary" style="margin-left:auto" onclick="openInsert()">+ New Complaint</button>
  </div>
  <div class="content">
    <?php if ($msg): ?><div class="alert alert-success">&#10003; <?= $msg ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-error">&#9888; <?= $err ?></div><?php endif; ?>
    <div class="table-card">
      <div class="table-header">
        <div><div class="table-title">All Complaints</div><div class="table-sub"><?= mysqli_num_rows($complaints) ?> total</div></div>
      </div>
      <table>
        <thead><tr><th>ID</th><th>User</th><th>Department</th><th>Type</th><th>Description</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($c = mysqli_fetch_assoc($complaints)):
            if ($c['status']=='Open') $bc='badge-open';
            elseif ($c['status']=='In Progress') $bc='badge-inprogress';
            else $bc='badge-resolved';
        ?>
          <tr>
            <td><code>CMP-<?= $c['complaint_id'] ?></code></td>
            <td><?= htmlspecialchars($c['user_name']) ?></td>
            <td><?= htmlspecialchars($c['department_name']) ?></td>
            <td><?= htmlspecialchars($c['complaint_type']) ?></td>
            <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($c['description']) ?></td>
            <td><?= $c['complaint_date'] ?></td>
            <td><span class="badge <?= $bc ?>"><?= $c['status'] ?></span></td>
            <td><div class="actions-cell">
              <button class="btn btn-warning btn-sm" onclick="openEdit(<?= $c['complaint_id'] ?>,<?= $c['user_id'] ?>,<?= $c['department_id'] ?>,'<?= addslashes($c['complaint_type']) ?>','<?= addslashes($c['description']) ?>','<?= $c['status'] ?>')">Edit</button>
              <button class="btn btn-danger btn-sm" onclick="openDelete(<?= $c['complaint_id'] ?>)">Delete</button>
            </div></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- INSERT -->
<div class="modal-overlay" id="insertModal">
  <div class="modal">
    <div class="modal-title">New Complaint</div>
    <form method="POST">
      <input type="hidden" name="action" value="insert">
      <div class="form-group"><label>User</label>
        <select name="user_id" required>
          <option value="">Select user</option>
          <?php foreach($usersArr as $u): ?><option value="<?= $u['user_id'] ?>"><?= htmlspecialchars($u['user_name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Department</label>
        <select name="department_id" required>
          <option value="">Select department</option>
          <?php foreach($deptsArr as $d): ?><option value="<?= $d['department_id'] ?>"><?= htmlspecialchars($d['department_name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Complaint Type</label>
        <select name="complaint_type" required>
          <option value="">Select type</option>
          <option>Network Issue</option><option>Office Issue</option><option>Facility Issue</option>
          <option>Academic Issue</option><option>Hostel Issue</option><option>Transport Issue</option><option>Other</option>
        </select>
      </div>
      <div class="form-group"><label>Description</label><textarea name="description" required placeholder="Describe the issue..."></textarea></div>
      <div class="form-group"><label>Status</label>
        <select name="status" required>
          <option>Open</option><option>In Progress</option><option>Resolved</option>
        </select>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('insertModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>
</div>

<!-- EDIT -->
<div class="modal-overlay" id="editModal">
  <div class="modal">
    <div class="modal-title">Edit Complaint</div>
    <form method="POST">
      <input type="hidden" name="action" value="update">
      <input type="hidden" name="complaint_id" id="edit_id">
      <div class="form-group"><label>User</label>
        <select name="user_id" id="edit_user" required>
          <?php foreach($usersArr as $u): ?><option value="<?= $u['user_id'] ?>"><?= htmlspecialchars($u['user_name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Department</label>
        <select name="department_id" id="edit_dept" required>
          <?php foreach($deptsArr as $d): ?><option value="<?= $d['department_id'] ?>"><?= htmlspecialchars($d['department_name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Complaint Type</label>
        <select name="complaint_type" id="edit_type" required>
          <option>Network Issue</option><option>Office Issue</option><option>Facility Issue</option>
          <option>Academic Issue</option><option>Hostel Issue</option><option>Transport Issue</option><option>Other</option>
        </select>
      </div>
      <div class="form-group"><label>Description</label><textarea name="description" id="edit_desc" required></textarea></div>
      <div class="form-group"><label>Status</label>
        <select name="status" id="edit_status" required>
          <option>Open</option><option>In Progress</option><option>Resolved</option>
        </select>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('editModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<!-- DELETE -->
<div class="modal-overlay" id="deleteModal">
  <div class="confirm-modal">
    <div class="confirm-icon">&#128465;</div>
    <div class="confirm-title">Delete Complaint?</div>
    <div class="confirm-text">This will also remove linked actions and feedback.</div>
    <form method="POST">
      <input type="hidden" name="action" value="delete">
      <input type="hidden" name="complaint_id" id="delete_id">
      <div class="confirm-btns">
        <button type="button" class="btn btn-ghost" onclick="closeModal('deleteModal')">Cancel</button>
        <button type="submit" class="btn btn-danger">Yes, Delete</button>
      </div>
    </form>
  </div>
</div>

<script>
function openInsert(){ document.getElementById('insertModal').classList.add('open'); }
function openEdit(id,uid,did,type,desc,status){
  document.getElementById('edit_id').value=id;
  document.getElementById('edit_user').value=uid;
  document.getElementById('edit_dept').value=did;
  document.getElementById('edit_type').value=type;
  document.getElementById('edit_desc').value=desc;
  document.getElementById('edit_status').value=status;
  document.getElementById('editModal').classList.add('open');
}
function openDelete(id){
  document.getElementById('delete_id').value=id;
  document.getElementById('deleteModal').classList.add('open');
}
function closeModal(id){ document.getElementById(id).classList.remove('open'); }
document.querySelectorAll('.modal-overlay').forEach(m=>m.addEventListener('click',function(e){ if(e.target===this) this.classList.remove('open'); }));
</script>
</body></html>
