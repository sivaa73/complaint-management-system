<?php
session_start();
include 'db.php';
$msg = $err = '';

if (isset($_POST['action_op'])) {
    if ($_POST['action_op'] == 'insert') {
        $cid  = (int)$_POST['complaint_id'];
        $date = date('Y-m-d');
        $act  = mysqli_real_escape_string($conn, $_POST['action_taken']);
        $by   = mysqli_real_escape_string($conn, $_POST['handled_by']);
        $cat  = mysqli_real_escape_string($conn, $_POST['action_date']);
        if (mysqli_query($conn, "INSERT INTO ACTION (complaint_id,action_taken,handled_by,action_date) VALUES ($cid,'$act','$by','$cat')"))
            $msg = "Action added!";
        else $err = mysqli_error($conn);
    }
    if ($_POST['action_op'] == 'update') {
        $id  = (int)$_POST['action_id'];
        $cid = (int)$_POST['complaint_id'];
        $act = mysqli_real_escape_string($conn, $_POST['action_taken']);
        $by  = mysqli_real_escape_string($conn, $_POST['handled_by']);
        $cat = mysqli_real_escape_string($conn, $_POST['action_date']);
        if (mysqli_query($conn, "UPDATE ACTION SET complaint_id=$cid,action_taken='$act',handled_by='$by',action_date='$cat' WHERE action_id=$id"))
            $msg = "Action updated!";
        else $err = mysqli_error($conn);
    }
    if ($_POST['action_op'] == 'delete') {
        $id = (int)$_POST['action_id'];
        if (mysqli_query($conn, "DELETE FROM ACTION WHERE action_id=$id")) $msg = "Action deleted.";
        else $err = mysqli_error($conn);
    }
}

$actions = mysqli_query($conn, "SELECT A.*,C.complaint_type FROM ACTION A JOIN COMPLAINT C ON A.complaint_id=C.complaint_id ORDER BY A.action_id DESC");
$complaints = mysqli_query($conn, "SELECT complaint_id,complaint_type FROM COMPLAINT ORDER BY complaint_id");
$compArr = []; $cr = mysqli_query($conn,"SELECT complaint_id,complaint_type FROM COMPLAINT");
while($c=mysqli_fetch_assoc($cr)) $compArr[]=$c;
?>
<!DOCTYPE html><html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Manage Actions — Resolve</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main">
  <div class="topbar">
    <div><div class="page-label">Admin</div><div class="page-title">Manage Actions</div></div>
    <button class="btn btn-primary" style="margin-left:auto" onclick="openInsert()">+ Add Action</button>
  </div>
  <div class="content">
    <?php if ($msg): ?><div class="alert alert-success">&#10003; <?= $msg ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-error">&#9888; <?= $err ?></div><?php endif; ?>
    <div class="table-card">
      <div class="table-header">
        <div><div class="table-title">All Actions</div><div class="table-sub"><?= mysqli_num_rows($actions) ?> total</div></div>
      </div>
      <table>
        <thead><tr><th>ID</th><th>Complaint</th><th>Action Taken</th><th>Category</th><th>Handled By</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($a = mysqli_fetch_assoc($actions)): ?>
          <tr>
            <td><code><?= $a['action_id'] ?></code></td>
            <td>CMP-<?= $a['complaint_id'] ?> &mdash; <?= htmlspecialchars($a['complaint_type']) ?></td>
            <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($a['action_taken']) ?></td>
            <td><?= htmlspecialchars($a['action_cate'] ?? '—') ?></td>
            <td><?= htmlspecialchars($a['handled_by']) ?></td>
            <td><div class="actions-cell">
              <button class="btn btn-warning btn-sm" onclick="openEdit(<?= $a['action_id'] ?>,<?= $a['complaint_id'] ?>,'<?= addslashes($a['action_taken']) ?>','<?= addslashes($a['handled_by']) ?>','<?= addslashes($a['action_cate'] ?? '') ?>')">Edit</button>
              <button class="btn btn-danger btn-sm" onclick="openDelete(<?= $a['action_id'] ?>)">Delete</button>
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
    <div class="modal-title">Add Action</div>
    <form method="POST">
      <input type="hidden" name="action_op" value="insert">
      <div class="form-group"><label>Complaint</label>
        <select name="complaint_id" required>
          <option value="">Select complaint</option>
          <?php foreach($compArr as $c): ?><option value="<?= $c['complaint_id'] ?>">CMP-<?= $c['complaint_id'] ?> — <?= htmlspecialchars($c['complaint_type']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Action Taken</label><textarea name="action_taken" required placeholder="Describe what was done..."></textarea></div>
      <div class="form-group"><label>Category</label>
        <select name="action_date">
          <option value="">Select category</option>
          <option>Investigation</option><option>Repair</option><option>Escalation</option><option>Resolution</option><option>Follow-up</option>
        </select>
      </div>
      <div class="form-group"><label>Handled By</label><input name="handled_by" required placeholder="Staff name"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('insertModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Add Action</button>
      </div>
    </form>
  </div>
</div>

<!-- EDIT -->
<div class="modal-overlay" id="editModal">
  <div class="modal">
    <div class="modal-title">Edit Action</div>
    <form method="POST">
      <input type="hidden" name="action_op" value="update">
      <input type="hidden" name="action_id" id="edit_id">
      <div class="form-group"><label>Complaint</label>
        <select name="complaint_id" id="edit_cid" required>
          <?php foreach($compArr as $c): ?><option value="<?= $c['complaint_id'] ?>">CMP-<?= $c['complaint_id'] ?> — <?= htmlspecialchars($c['complaint_type']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Action Taken</label><textarea name="action_taken" id="edit_act" required></textarea></div>
      <div class="form-group"><label>Category</label>
        <select name="action_date" id="edit_cat">
          <option value="">Select category</option>
          <option>Investigation</option><option>Repair</option><option>Escalation</option><option>Resolution</option><option>Follow-up</option>
        </select>
      </div>
      <div class="form-group"><label>Handled By</label><input name="handled_by" id="edit_by" required></div>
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
    <div class="confirm-title">Delete Action?</div>
    <div class="confirm-text">This action record will be permanently removed.</div>
    <form method="POST">
      <input type="hidden" name="action_op" value="delete">
      <input type="hidden" name="action_id" id="delete_id">
      <div class="confirm-btns">
        <button type="button" class="btn btn-ghost" onclick="closeModal('deleteModal')">Cancel</button>
        <button type="submit" class="btn btn-danger">Yes, Delete</button>
      </div>
    </form>
  </div>
</div>

<script>
function openInsert(){ document.getElementById('insertModal').classList.add('open'); }
function openEdit(id,cid,act,by,cat){
  document.getElementById('edit_id').value=id;
  document.getElementById('edit_cid').value=cid;
  document.getElementById('edit_act').value=act;
  document.getElementById('edit_by').value=by;
  document.getElementById('edit_cat').value=cat;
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
