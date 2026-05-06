<?php
session_start();
include 'db.php';
$msg = $err = '';

if (isset($_POST['action'])) {
    if ($_POST['action'] == 'insert') {
        $cid  = (int)$_POST['complaint_id'];
        $rat  = (int)$_POST['rating'];
        $com  = mysqli_real_escape_string($conn, $_POST['comments']);
        if (mysqli_query($conn, "INSERT INTO FEEDBACK (complaint_id,rating,comments) VALUES ($cid,$rat,'$com')"))
            $msg = "Feedback added!";
        else $err = mysqli_error($conn);
    }
    if ($_POST['action'] == 'update') {
        $id  = (int)$_POST['feedback_id'];
        $cid = (int)$_POST['complaint_id'];
        $rat = (int)$_POST['rating'];
        $com = mysqli_real_escape_string($conn, $_POST['comments']);
        if (mysqli_query($conn, "UPDATE FEEDBACK SET complaint_id=$cid,rating=$rat,comments='$com' WHERE feedback_id=$id"))
            $msg = "Feedback updated!";
        else $err = mysqli_error($conn);
    }
    if ($_POST['action'] == 'delete') {
        $id = (int)$_POST['feedback_id'];
        if (mysqli_query($conn, "DELETE FROM FEEDBACK WHERE feedback_id=$id")) $msg = "Feedback deleted.";
        else $err = mysqli_error($conn);
    }
}

$feedbacks = mysqli_query($conn, "SELECT F.*,C.complaint_type,U.user_name FROM FEEDBACK F JOIN COMPLAINT C ON F.complaint_id=C.complaint_id JOIN USER U ON C.user_id=U.user_id ORDER BY F.feedback_id DESC");
$compArr = []; $cr = mysqli_query($conn,"SELECT complaint_id,complaint_type FROM COMPLAINT WHERE status='Resolved'");
while($c=mysqli_fetch_assoc($cr)) $compArr[]=$c;
?>
<!DOCTYPE html><html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Manage Feedback — Resolve</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<style>
.stars { color: #f59e0b; font-size: 14px; letter-spacing: 1px; }
.rating-input { display: flex; gap: 6px; margin-top: 4px; }
.rating-input input[type=radio] { display:none; }
.rating-input label { font-size: 22px; cursor: pointer; color: #d1d5db; transition: color 0.15s; }
.rating-input input[type=radio]:checked ~ label,
.rating-input label:hover,
.rating-input label:hover ~ label { color: #f59e0b; }
.rating-row { display: flex; flex-direction: row-reverse; }
.rating-row label:hover,
.rating-row label:hover ~ label,
.rating-row input:checked ~ label { color: #f59e0b; }
</style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main">
  <div class="topbar">
    <div><div class="page-label">Admin</div><div class="page-title">Manage Feedback</div></div>
    <button class="btn btn-primary" style="margin-left:auto" onclick="openInsert()">+ Add Feedback</button>
  </div>
  <div class="content">
    <?php if ($msg): ?><div class="alert alert-success">&#10003; <?= $msg ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-error">&#9888; <?= $err ?></div><?php endif; ?>
    <div class="table-card">
      <div class="table-header">
        <div><div class="table-title">All Feedback</div><div class="table-sub"><?= mysqli_num_rows($feedbacks) ?> entries</div></div>
      </div>
      <table>
        <thead><tr><th>ID</th><th>Complaint</th><th>User</th><th>Rating</th><th>Comments</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($f = mysqli_fetch_assoc($feedbacks)):
            $stars = str_repeat('&#9733;', (int)$f['rating']) . str_repeat('&#9734;', 5 - (int)$f['rating']);
        ?>
          <tr>
            <td><code><?= $f['feedback_id'] ?></code></td>
            <td>CMP-<?= $f['complaint_id'] ?> &mdash; <?= htmlspecialchars($f['complaint_type']) ?></td>
            <td><?= htmlspecialchars($f['user_name']) ?></td>
            <td><span class="stars"><?= $stars ?></span> <small style="color:var(--text-muted)"><?= $f['rating'] ?>/5</small></td>
            <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($f['comments']) ?></td>
            <td><div class="actions-cell">
              <button class="btn btn-warning btn-sm" onclick="openEdit(<?= $f['feedback_id'] ?>,<?= $f['complaint_id'] ?>,<?= $f['rating'] ?>,'<?= addslashes($f['comments']) ?>')">Edit</button>
              <button class="btn btn-danger btn-sm" onclick="openDelete(<?= $f['feedback_id'] ?>)">Delete</button>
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
    <div class="modal-title">Add Feedback</div>
    <form method="POST">
      <input type="hidden" name="action" value="insert">
      <div class="form-group"><label>Complaint (Resolved)</label>
        <select name="complaint_id" required>
          <option value="">Select complaint</option>
          <?php foreach($compArr as $c): ?><option value="<?= $c['complaint_id'] ?>">CMP-<?= $c['complaint_id'] ?> — <?= htmlspecialchars($c['complaint_type']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Rating (1–5)</label>
        <select name="rating" required>
          <option value="">Select rating</option>
          <option value="5">&#9733;&#9733;&#9733;&#9733;&#9733; Excellent (5)</option>
          <option value="4">&#9733;&#9733;&#9733;&#9733;&#9734; Good (4)</option>
          <option value="3">&#9733;&#9733;&#9733;&#9734;&#9734; Average (3)</option>
          <option value="2">&#9733;&#9733;&#9734;&#9734;&#9734; Poor (2)</option>
          <option value="1">&#9733;&#9734;&#9734;&#9734;&#9734; Very Poor (1)</option>
        </select>
      </div>
      <div class="form-group"><label>Comments</label><textarea name="comments" placeholder="Share feedback about how the complaint was handled..."></textarea></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('insertModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit Feedback</button>
      </div>
    </form>
  </div>
</div>

<!-- EDIT -->
<div class="modal-overlay" id="editModal">
  <div class="modal">
    <div class="modal-title">Edit Feedback</div>
    <form method="POST">
      <input type="hidden" name="action" value="update">
      <input type="hidden" name="feedback_id" id="edit_id">
      <div class="form-group"><label>Complaint</label>
        <select name="complaint_id" id="edit_cid" required>
          <?php foreach($compArr as $c): ?><option value="<?= $c['complaint_id'] ?>">CMP-<?= $c['complaint_id'] ?> — <?= htmlspecialchars($c['complaint_type']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Rating</label>
        <select name="rating" id="edit_rating" required>
          <option value="5">&#9733;&#9733;&#9733;&#9733;&#9733; Excellent (5)</option>
          <option value="4">&#9733;&#9733;&#9733;&#9733;&#9734; Good (4)</option>
          <option value="3">&#9733;&#9733;&#9733;&#9734;&#9734; Average (3)</option>
          <option value="2">&#9733;&#9733;&#9734;&#9734;&#9734; Poor (2)</option>
          <option value="1">&#9733;&#9734;&#9734;&#9734;&#9734; Very Poor (1)</option>
        </select>
      </div>
      <div class="form-group"><label>Comments</label><textarea name="comments" id="edit_comments"></textarea></div>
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
    <div class="confirm-title">Delete Feedback?</div>
    <div class="confirm-text">This feedback entry will be permanently removed.</div>
    <form method="POST">
      <input type="hidden" name="action" value="delete">
      <input type="hidden" name="feedback_id" id="delete_id">
      <div class="confirm-btns">
        <button type="button" class="btn btn-ghost" onclick="closeModal('deleteModal')">Cancel</button>
        <button type="submit" class="btn btn-danger">Yes, Delete</button>
      </div>
    </form>
  </div>
</div>

<script>
function openInsert(){ document.getElementById('insertModal').classList.add('open'); }
function openEdit(id,cid,rating,comments){
  document.getElementById('edit_id').value=id;
  document.getElementById('edit_cid').value=cid;
  document.getElementById('edit_rating').value=rating;
  document.getElementById('edit_comments').value=comments;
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
