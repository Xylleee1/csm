<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';
// Optional helpers (you can add later if you made helpers.php)
// require_once __DIR__ . '/includes/helpers.php';

// Access control: only Admin or Assistant can process returns
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'assistant'])) {
    echo "<p>Access denied.</p>";
    require_once __DIR__ . '/includes/footer.php';
    exit();
}

$message = "";

// If form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['process_return'])) {
    $request_id = intval($_POST['request_id']);
    $condition_on_return = trim($_POST['condition_on_return']);
    $remarks = trim($_POST['remarks']);
    $return_date = date('Y-m-d');

    // Check if request exists and not yet returned
    $check = mysqli_prepare($conn, "SELECT request_id, status, date_needed FROM borrow_requests WHERE request_id = ?");
    mysqli_stmt_bind_param($check, 'i', $request_id);
    mysqli_stmt_execute($check);
    $result = mysqli_stmt_get_result($check);
    $request = mysqli_fetch_assoc($result);

    if (!$request) {
        $message = "<p style='color:red;'>Borrow request not found.</p>";
    } elseif ($request['status'] === 'Returned') {
        $message = "<p style='color:orange;'>This apparatus has already been returned.</p>";
    } else {
        // Update status to Returned
        $update = mysqli_prepare($conn, "
            UPDATE borrow_requests 
            SET status='Returned', date_returned=?, remarks=? 
            WHERE request_id=?");
        mysqli_stmt_bind_param($update, 'ssi', $return_date, $remarks, $request_id);
        mysqli_stmt_execute($update);

        // Insert into returns table
        $stmt = mysqli_prepare($conn, "
            INSERT INTO returns (request_id, return_date, condition_on_return, remarks) 
            VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'isss', $request_id, $return_date, $condition_on_return, $remarks);
        mysqli_stmt_execute($stmt);

        // Get related transaction (if exists)
        $trans = mysqli_query($conn, "SELECT transaction_id, borrow_date FROM transactions WHERE request_id = $request_id");
        $t = mysqli_fetch_assoc($trans);

        // Penalty logic
        $penalty_reason = "";
        $penalty_amount = 0;

        // 1. Late return (compare to needed date)
        $due_date = $request['date_needed'];
        if ($return_date > $due_date) {
            $penalty_reason .= "Late return ";
            $penalty_amount += 50.00; // you can change this value
        }

        // 2. Damaged apparatus
        if (strtolower($condition_on_return) === 'damaged') {
            $penalty_reason .= "Damaged apparatus";
            $penalty_amount += 100.00; // change depending on policy
        }

        // Insert penalty if applicable
        if ($penalty_amount > 0 && isset($t['transaction_id'])) {
            $pen_stmt = mysqli_prepare($conn, "
                INSERT INTO penalties (transaction_id, reason, amount, date_imposed) 
                VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($pen_stmt, 'isds', $t['transaction_id'], $penalty_reason, $penalty_amount, $return_date);
            mysqli_stmt_execute($pen_stmt);
        }

        $message = "<p style='color:green;'>Apparatus return processed successfully.</p>";
    }
}
?>

<h2>Process Apparatus Return</h2>

<?php if ($message) echo $message; ?>

<form method="POST" style="margin-bottom:20px;">
    <label>Request ID:</label>
    <input type="number" name="request_id" required>

    <label>Condition on Return:</label>
    <select name="condition_on_return" required>
        <option value="Good">Good</option>
        <option value="Damaged">Damaged</option>
        <option value="Lost">Lost</option>
    </select>

    <label>Remarks:</label>
    <input type="text" name="remarks" placeholder="Optional">

    <button type="submit" name="process_return">Process Return</button>
</form>

<!-- Show recent returns -->
<h3>Recent Returns</h3>
<table class="table" border="1" cellpadding="6" cellspacing="0" style="width:100%; border-collapse:collapse;">
<thead>
<tr style="background:#f2f2f2;">
    <th>ID</th>
    <th>Request ID</th>
    <th>Condition</th>
    <th>Remarks</th>
    <th>Date Returned</th>
</tr>
</thead>
<tbody>
<?php
$res = mysqli_query($conn, "SELECT * FROM returns ORDER BY return_date DESC");
while ($row = mysqli_fetch_assoc($res)): ?>
<tr>
    <td><?php echo $row['return_id']; ?></td>
    <td><?php echo $row['request_id']; ?></td>
    <td><?php echo htmlspecialchars($row['condition_on_return']); ?></td>
    <td><?php echo htmlspecialchars($row['remarks']); ?></td>
    <td><?php echo $row['return_date']; ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
