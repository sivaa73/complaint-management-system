<?php
session_start();
include 'db.php';
$msg = $err = '';

// INSERT
if (isset($_POST['action']) && $_POST['action'] == 'insert') {
    $n  = mysqli_real_escape_string($conn, $_POST['user_name']);
    $r  = mysqli_real_escape_string($conn, $_POST['role']);
    $e  = mysqli_real_escape_string($conn, $_POST['email']);
    $p  = mysqli_real_escape_string($conn, $_POST['phoneno']);
    $pw = mysqli_real_escape_string($conn, $_POST['password']);
    $sql = "INSERT INTO USER (user_name,role,email,phoneno,password) VALUES ('$n','$r','$e','$p','$pw')";
    if (mysqli_query($conn, $sql)) $msg = "User added successfully!";
    else $err = "Error: " . mysqli_error($conn);
}

// UPDATE
if (isset($_POST['action']) && $_POST['action'] == 'update') {
    $id = (int)$_POST['user_id'];
    $n  = mysqli_real_escape_string($conn, $_POST['user_name']);
    $r  = mysqli_real_escape_string($conn, $_POST['role']);
    $e  = mysqli_real_escape_string($conn, $_POST['email']);
    $p  = mysqli_real_escape_string($conn, $_POST['phoneno']);
    $sql = "UPDATE USER SET user_name='$n',role='$r',email='$e',phoneno='$p' WHERE user_id=$id";
    if (mysqli_query($conn, $sql)) $msg = "User updated successfully!";
    else $err = "Error: " . mysqli_error($conn);
}

// DELETE
if (isset($_POST['action']) && $_POST['action'] == 'delete') {
    $id = (int)$_POST['user_id'];
    if (mysqli_query($conn, "DELETE FROM USER WHERE user_id=$id")) $msg = "User deleted.";
    else $err = "Cannot delete — user may have linked complaints.";
}

$users = mysqli_query($conn, "SELECT * FROM USER ORDER BY user_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Manage Users — Resolve</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main">
  <div class="topbar">
    <div><div class="page-label">Admin</div><div class="page-title">Manage Users</div></div>
    <button class="btn btn-primary" style="margin-left:auto" onclick="openInsert()">+ Add User</button>
  </div>
  <div class="content">
    <?php if ($msg): ?><div class="alert alert-success">&#10003; <?= $msg ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-error">&#9888; <?= $err ?></div><?php endif; ?>

    <div class="table-card">
      <div class="table-header">
        <div><div class="table-title">All Users</div><div class="table-sub"><?= mysqli_num_rows($users) ?> total users</div></div>
      </div>
      <table>
        <thead>
          <tr><th>ID</th><th>Name</th><th>Role</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php while ($u = mysqli_fetch_assoc($users)): ?>
          <tr>
            <td><code><?= $u['user_id'] ?></code></td>
            <td><strong><?= htmlspecialchars($u['user_name']) ?></strong></td>
            <td><?= htmlspecialchars($u['role']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['phoneno']) ?></td>
            <td>
              <div class="actions-cell">
                <button class="btn btn-warning btn-sm"
                  onclick="openEdit(<?= $u['user_id'] ?>,'<?= addslashes($u['user_name']) ?>','<?= $u['role'] ?>','<?= addslashes($u['email']) ?>','<?= $u['phoneno'] ?>')">Edit</button>
                <button class="btn btn-danger btn-sm"
                  onclick="openDelete(<?= $u['user_id'] ?>,'<?= addslashes($u['user_name']) ?>')">Delete</button>
              </div>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- INSERT MODAL -->
<div class="modal-overlay" id="insertModal">
  <div class="modal">
    <div class="modal-title">Add New User</div>
    <form method="POST">
      <input type="hidden" name="action" value="insert">
      <div class="form-group"><label>Full Name</label><input name="user_name" required placeholder="e.g. Riya"></div>
      <div class="form-group"><label>Role</label>
        <select name="role" required>
          <option value="">Select role</option>
          <option>Student</option><option>Staff</option><option>Public</option>
        </select>
      </div>
      <div class="form-group"><label>Email</label><input type="email" name="email" required placeholder="user@example.com"></div>
      <div class="form-group"><label>Phone</label><input name="phoneno" placeholder="9XXXXXXXXX"></div>
      <div class="form-group"><label>Password</label><input type="password" name="password" required placeholder="••••••••"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('insertModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Add User</button>
      </div>
    </form>
  </div>
</div>

<!-- EDIT MODAL -->
<div class="modal-overlay" id="editModal">
  <div class="modal">
    <div class="modal-title">Edit User</div>
    <form method="POST">
      <input type="hidden" name="action" value="update">
      <input type="hidden" name="user_id" id="edit_id">
      <div class="form-group"><label>Full Name</label><input name="user_name" id="edit_name" required></div>
      <div class="form-group"><label>Role</label>
        <select name="role" id="edit_role" required>
          <option>Student</option><option>Staff</option><option>Public</option>
        </select>
      </div>
      <div class="form-group"><label>Email</label><input type="email" name="email" id="edit_email" required></div>
      <div class="form-group"><label>Phone</label><input name="phoneno" id="edit_phone"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('editModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<!-- DELETE CONFIRM -->
<div class="modal-overlay" id="deleteModal">
  <div class="confirm-modal">
    <div class="confirm-icon">&#128465;</div>
    <div class="confirm-title">Delete User?</div>
    <div class="confirm-text" id="delete_text">This action cannot be undone.</div>
    <form method="POST">
      <input type="hidden" name="action" value="delete">
      <input type="hidden" name="user_id" id="delete_id">
      <div class="confirm-btns">
        <button type="button" class="btn btn-ghost" onclick="closeModal('deleteModal')">Cancel</button>
        <button type="submit" class="btn btn-danger">Yes, Delete</button>
      </div>
    </form>
  </div>
</div>

<script>
function openInsert(){ document.getElementById('insertModal').classList.add('open'); }
function openEdit(id,name,role,email,phone){
  document.getElementById('edit_id').value=id;
  document.getElementById('edit_name').value=name;
  document.getElementById('edit_role').value=role;
  document.getElementById('edit_email').value=email;
  document.getElementById('edit_phone').value=phone;
  document.getElementById('editModal').classList.add('open');
}
function openDelete(id,name){
  document.getElementById('delete_id').value=id;
  document.getElementById('delete_text').textContent='Delete user "'+name+'"? This cannot be undone.';
  document.getElementById('deleteModal').classList.add('open');
}
function closeModal(id){ document.getElementById(id).classList.remove('open'); }
document.querySelectorAll('.modal-overlay').forEach(m=>m.addEventListener('click',function(e){ if(e.target===this) this.classList.remove('open'); }));
</script>
</body></html>
