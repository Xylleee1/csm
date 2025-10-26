<?php
// penalties.php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'assistant'])) {
    echo "<p>Access denied.</p>";
    require_once __DIR__ . '/includes/footer.php';
    exit();
}

$message = ''; // for user feedback

/* ===========================
   ADD PENALTY
=========================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_penalty'])) {
    $transaction_id = intval($_POST['transaction_id']);
    $reason = trim($_POST['reason']);
    $amount = floatval($_POST['amount']);
    $date_imposed = $_POST['date_imposed'];

    // validate amount
    if ($amount <= 0) {
        $message = "<p style='color:red;'>Amount must be greater than zero.</p>";
    } else {
        // check if transaction exists
        $check = mysqli_prepare($conn, "SELECT transaction_id FROM transactions WHERE transaction_id = ?");
        mysqli_stmt_bind_param($check, 'i', $transaction_id);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) === 0) {
            $message = "<p style='color:red;'>Transaction ID not found.</p>";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO penalties (transaction_id, reason, amount, date_imposed) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'isds', $transaction_id, $reason, $amount, $date_imposed);
            if (mysqli_stmt_execute($stmt)) {
                $message = "<p style='color:green;'>Penalty added successfully.</p>";
            } else {
                $message = "<p style='color:red;'>Failed to add penalty.</p>";
            }
        }
    }
}

/* ===========================
   DELETE PENALTY
=========================== */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $del = mysqli_prepare($conn, "DELETE FROM penalties WHERE penalty_id = ?");
    mysqli_stmt_bind_param($del, 'i', $id);
    if (mysqli_stmt_execute($del)) {
        $message = "<p style='color:green;'>Penalty deleted successfully.</p>";
    } else {
        $message = "<p style='color:red;'>Failed to delete penalty.</p>";
    }
}

/* ===========================
   EDIT PENALTY
=========================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_penalty'])) {
    $penalty_id = intval($_POST['penalty_id']);
    $reason = trim($_POST['reason']);
    $amount = floatval($_POST['amount']);
    $date_imposed = $_POST['date_imposed'];

    if ($amount <= 0) {
        $message = "<p style='color:red;'>Amount must be greater than zero.</p>";
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE penalties SET reason=?, amount=?, date_imposed=? WHERE penalty_id=?");
        mysqli_stmt_bind_param($stmt, 'sdsi', $reason, $amount, $date_imposed, $penalty_id);
        if (mysqli_stmt_execute($stmt)) {
            $message = "<p style='color:green;'>Penalty updated successfully.</p>";
        } else {
            $message = "<p style='color:red;'>Failed to update penalty.</p>";
        }
    }
}

/* ===========================
   FETCH PENALTIES
=========================== */
$res = mysqli_query($conn, "SELECT p.*, t.request_id, br.student_id, u.full_name AS student_name
    FROM penalties p
    LEFT JOIN transactions t ON p.transaction_id = t.transaction_id
    LEFT JOIN borrow_requests br ON t.request_id = br.request_id
    LEFT JOIN users u ON br.student_id = u.user_id
    ORDER BY p.date_imposed DESC");
?>

<h2>Penalties</h2>

<?php if ($message) echo $message; ?>

<!-- Add Penalty Form -->
<form method="POST" style="margin-bottom:20px;">
    <input type="number" name="transaction_id" placeholder="Transaction ID" required>
    <input type="text" name="reason" placeholder="Reason" required>
    <input type="number" step="0.01" name="amount" placeholder="Amount" required>
    <input type="date" name="date_imposed" value="<?php echo date('Y-m-d'); ?>" required>
    <button name="add_penalty">Add Penalty</button>
</form>

<!-- Table of Penalties -->
<table class="table" border="1" cellpadding="6" cellspacing="0" style="width:100%; border-collapse:collapse;">
<thead>
<tr style="background:#f2f2f2;">
    <th>ID</th>
    <th>Txn ID</th>
    <th>Student</th>
    <th>Amount</th>
    <th>Reason</th>
    <th>Date</th>
    <th>Actions</th>
</tr>
</thead>
<tbody>
<?php while($p = mysqli_fetch_assoc($res)): ?>
<tr>
    <td><?php echo $p['penalty_id'];?></td>
    <td><?php echo $p['transaction_id'];?></td>
    <td><?php echo htmlspecialchars($p['student_name'] ?? '-');?></td>
    <td><?php echo number_format($p['amount'],2);?></td>
    <td><?php echo htmlspecialchars($p['reason']);?></td>
    <td><?php echo $p['date_imposed'];?></td>
    <td>
        <!-- Edit Form -->
        <form method="POST" style="display:inline;">
            <input type="hidden" name="penalty_id" value="<?php echo $p['penalty_id']; ?>">
            <input type="text" name="reason" value="<?php echo htmlspecialchars($p['reason']); ?>" required>
            <input type="number" step="0.01" name="amount" value="<?php echo $p['amount']; ?>" required>
            <input type="date" name="date_imposed" value="<?php echo $p['date_imposed']; ?>" required>
            <button name="edit_penalty" style="background:orange; color:white;">Update</button>
        </form>
        <!-- Delete Button -->
        <a href="?delete=<?php echo $p['penalty_id']; ?>" onclick="return confirm('Are you sure you want to delete this penalty?');" style="color:red; margin-left:5px;">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
