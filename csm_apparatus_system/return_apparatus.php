<?php
// return_apparatus.php
session_start();
require_once 'includes/db.php';
require_once 'includes/helpers.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

// Fetch requests that are currently borrowed or approved and not returned
$sql = "SELECT br.request_id, br.student_id, u.username AS student_name, br.apparatus_id, a.name AS apparatus_name, br.date_needed, br.time_from, br.time_to, br.status
        FROM borrow_requests br
        JOIN users u ON br.student_id = u.user_id
        JOIN apparatus a ON br.apparatus_id = a.apparatus_id
        WHERE br.status IN ('Approved','Borrowed')
        ORDER BY br.date_needed DESC";
$result = $conn->query($sql);
?>
<?php include 'includes/header.php'; ?>
<div class="container">
  <h2>Mark Return</h2>
  <table class="table">
    <thead>
      <tr><th>Request ID</th><th>Student</th><th>Apparatus</th><th>Date Needed</th><th>Status</th><th>Action</th></tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?=htmlspecialchars($row['request_id'])?></td>
        <td><?=htmlspecialchars($row['student_name'])?></td>
        <td><?=htmlspecialchars($row['apparatus_name'])?></td>
        <td><?=htmlspecialchars($row['date_needed'])?> <?=htmlspecialchars($row['time_from'])." - ".htmlspecialchars($row['time_to'])?></td>
        <td><?=htmlspecialchars($row['status'])?></td>
        <td>
          <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#returnModal<?= $row['request_id'] ?>">Mark Return</button>
        </td>
      </tr>

      <!-- Return Modal -->
      <div class="modal fade" id="returnModal<?= $row['request_id'] ?>" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
          <form method="post" action="process_return.php">
            <input type="hidden" name="request_id" value="<?= $row['request_id'] ?>">
            <div class="modal-content">
              <div class="modal-header"><h5 class="modal-title">Return Request #<?= $row['request_id'] ?></h5></div>
              <div class="modal-body">
                <div class="form-group">
                  <label>Condition on return</label>
                  <select name="condition_on_return" class="form-control" required>
                    <option value="good">Good</option>
                    <option value="damaged">Damaged</option>
                    <option value="lost">Lost</option>
                    <option value="other">Other</option>
                  </select>
                </div>
                <div class="form-group">
                  <label>Remarks (optional)</label>
                  <textarea name="remarks" class="form-control"></textarea>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-success">Confirm Return</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
              </div>
            </div>
          </form>
        </div>
      </div>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include 'includes/footer.php'; ?>
