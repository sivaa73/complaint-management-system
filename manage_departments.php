<?php
session_start();
include 'db.php';
$msg = $err = '';

if (isset($_POST['action'])) {
    if ($_POST['action'] == 'insert') {
        $n = mysqli_real_escape_string($conn, $_POST['department_name']);
        $e = mysqli_real_escape_string($conn, $_POST['contact_email']);
        if (mysqli_query($conn, "INSERT INTO DEPARTMENT (department_name,contact_email) VALUES ('$n','$e')"))
            $msg = "Department added!";
        else $err = mysqli_error($conn);
    }
    if ($_POST['action'] == 'update') {
        $id = (int)$_POST['department_id'];
        $n  = mysqli_real_escape_string($conn, $_POST['department_name']);
        $e  = mysqli_real_escape_string($conn, $_POST['contact_email']);
        if (mysqli_query($conn, "UPDATE DEPARTMENT SET department_name='$n',contact_email='$e' WHERE department_id=$id"))
            $msg = "Department updated!";
        else $err = mysqli_error($conn);
    }
    if ($_POST['action'] == 'delete') {
        $id = (int)$_POST['department_id'];
        if (mysqli_query($conn, "DELETE FROM DEPARTMENT WHERE department_id=$id"))
            $msg = "Department deleted.";
        else $err = "Cannot delete — complaints may be linked to this department.";
    }
}
$depts = mysqli_query($conn, "SELECT * FROM DEPARTMENT ORDER BY department_id");
?>
<!DOCTYPE html><html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Manage Departments — Resolve</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main">
  <div class="topbar">
    <div><div class="page-label">Admin</div><div class="page-title">Manage Departments</div></div>
    <button class="btn btn-primary" style="margin-left:auto" onclick="openInsert()">+ Add Department</button>
  </div>
  <div class="content">
    <?php if ($msg): ?><div class="alert alert-success">&#10003; <?= $msg ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-error">&#9888; <?= $err ?></div><?php endif; ?>
    <div class="table-card">
      <div class="table-header">
        <div><div class="table-title">All Departments</div><div class="table-sub"><?= mysqli_num_rows($depts) ?> departments</div></div>
      </div>
      <table>
        <thead><tr><th>ID</th><th>Department Name</th><th>Contact Email</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($d = mysqli_fetch_assoc($depts)): ?>
          <tr>
            <td><code><?= $d['department_id'] ?></code></td>
            <td>&#127970; <?= htmlspecialchars($d['department_name']) ?></td>
            <td><?= htmlspecialchars($d['contact_email']) ?></td>
            <td><div class="actions-cell">
              <button class="btn btn-warning btn-sm" onclick="openEdit(<?= $d['department_id'] ?>,'<?= addslashes($d['department_name']) ?>','<?= addslashes($d['contact_email']) ?>')">Edit</button>
              <button class="btn btn-danger btn-sm" onclick="openDelete(<?= $d['department_id'] ?>,'<?= addslashes($d['department_name']) ?>')">Delete</button>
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
    <div class="modal-title">Add Department</div>
    <form method="POST">
      <input type="hidden" name="action" value="insert">
      <div class="form-group"><label>Department Name</label><input name="department_name" required placeholder="e.g. IT Support"></div>
      <div class="form-group"><label>Contact Email</label><input type="email" name="contact_email" required placeholder="dept@college.com"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('insertModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Add</button>
      </div>
    </form>
  </div>
</div>

<!-- EDIT -->
<div class="modal-overlay" id="editModal">
  <div class="modal">
    <div class="modal-title">Edit Department</div>
    <form method="POST">
      <input type="hidden" name="action" value="update">
      <input type="hidden" name="department_id" id="edit_id">
      <div class="form-group"><label>Department Name</label><input name="department_name" id="edit_name" required></div>
      <div class="form-group"><label>Contact Email</label><input type="email" name="contact_email" id="edit_email" required></div>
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
    <div class="confirm-title">Delete Department?</div>
    <div class="confirm-text" id="delete_text"></div>
    <form method="POST">
      <input type="hidden" name="action" value="delete">
      <input type="hidden" name="department_id" id="delete_id">
      <div class="confirm-btns">
        <button type="button" class="btn btn-ghost" onclick="closeModal('deleteModal')">Cancel</button>
        <button type="submit" class="btn btn-danger">Yes, Delete</button>
      </div>
    </form>
  </div>
</div>

<script>
function openInsert(){ document.getElementById('insertModal').classList.add('open'); }
function openEdit(id,name,email){
  document.getElementById('edit_id').value=id;
  document.getElementById('edit_name').value=name;
  document.getElementById('edit_email').value=email;
  document.getElementById('editModal').classList.add('open');
}
function openDelete(id,name){
  document.getElementById('delete_id').value=id;
  document.getElementById('delete_text').textContent='Delete "'+name+'"? Complaints linked to it may break.';
  document.getElementById('deleteModal').classList.add('open');
}
function closeModal(id){ document.getElementById(id).classList.remove('open'); }
document.querySelectorAll('.modal-overlay').forEach(m=>m.addEventListener('click',function(e){ if(e.target===this) this.classList.remove('open'); }));
</script>
</body></html>
