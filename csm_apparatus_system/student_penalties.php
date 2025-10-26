<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    echo "<p>Access denied.</p>";
    require_once __DIR__ . '/includes/footer.php';
    exit();
}

$student_id = $_SESSION['user_id'];

$query = "
    SELECT p.*, t.request_id
    FROM penalties p
    LEFT JOIN transactions t ON p.transaction_id = t.transaction_id
    LEFT JOIN borrow_requests br ON t.request_id = br.request_id
    WHERE br.student_id = ?
    ORDER BY p.date_imposed DESC
";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<div class="card shadow-sm mt-3">
  <div class="card-header bg-primary text-white">
    <h5 class="mb-0">My Penalties</h5>
  </div>
  <div class="card-body">
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Transaction</th>
          <th>Reason</th>
          <th>Amount</th>
          <th>Date</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
          <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><?= $row['penalty_id']; ?></td>
              <td><?= $row['transaction_id']; ?></td>
              <td><?= htmlspecialchars($row['reason']); ?></td>
              <td>₱<?= number_format($row['amount'], 2); ?></td>
              <td><?= $row['date_imposed']; ?></td>
              <td><span class="badge bg-danger">Unpaid</span></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center text-muted">You have no penalties.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>


<?php require_once __DIR__ . '/includes/footer.php'; ?>
