<?php
// transactions.php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin','assistant'])) {
    echo "<p>Access denied.</p>";
    require_once __DIR__ . '/includes/footer.php';
    exit();
}

/* Mark as released: set borrow_requests.status to 'released' and decrement apparatus qty and create transactions row */
if (isset($_GET['release'])) {
    $rid = intval($_GET['release']);
    // get request details
    $rq = mysqli_query($conn, "SELECT * FROM borrow_requests WHERE request_id = $rid");
    if ($row = mysqli_fetch_assoc($rq)) {
        $aid = $row['apparatus_id'];
        $qty = $row['quantity'];
        // decrement apparatus quantity
        mysqli_query($conn, "UPDATE apparatus SET quantity = GREATEST(quantity - $qty, 0) WHERE apparatus_id = $aid");
        // update request
        mysqli_query($conn, "UPDATE borrow_requests SET status='released' WHERE request_id = $rid");
        // create transaction
        $now = date('Y-m-d H:i:s');
        $stmt = mysqli_prepare($conn, "INSERT INTO transactions (request_id, date_borrowed) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, 'is', $rid, $now);
        mysqli_stmt_execute($stmt);
    }
    header('Location: transactions.php');
    exit();
}

/* Mark as returned: set request status, update transaction date_returned, increase apparatus quantity back */
if (isset($_GET['return'])) {
    $rid = intval($_GET['return']);
    // find transaction
    $tq = mysqli_query($conn, "SELECT t.* FROM transactions t WHERE t.request_id = $rid ORDER BY t.transaction_id DESC LIMIT 1");
    if ($trow = mysqli_fetch_assoc($tq)) {
        $tid = $trow['transaction_id'];
        $now = date('Y-m-d H:i:s');
        mysqli_query($conn, "UPDATE transactions SET date_returned = '$now' WHERE transaction_id = $tid");
    }
    // restore apparatus quantity
    $rq = mysqli_query($conn, "SELECT * FROM borrow_requests WHERE request_id = $rid");
    if ($r = mysqli_fetch_assoc($rq)) {
        $aid = $r['apparatus_id'];
        $qty = $r['quantity'];
        mysqli_query($conn, "UPDATE apparatus SET quantity = quantity + $qty WHERE apparatus_id = $aid");
    }
    mysqli_query($conn, "UPDATE borrow_requests SET status='returned' WHERE request_id = $rid");
    header('Location: transactions.php');
    exit();
}

/* Show pending approved requests for release, and released transactions */
$pending = mysqli_query($conn, "SELECT br.*, u.full_name AS student, a.name AS apparatus FROM borrow_requests br
            LEFT JOIN users u ON br.student_id = u.user_id
            LEFT JOIN apparatus a ON br.apparatus_id = a.apparatus_id
            WHERE br.status = 'approved' ORDER BY br.date_requested DESC");

$released = mysqli_query($conn, "SELECT br.*, t.*, u.full_name AS student, a.name AS apparatus FROM borrow_requests br
            LEFT JOIN transactions t ON t.request_id = br.request_id
            LEFT JOIN users u ON br.student_id = u.user_id
            LEFT JOIN apparatus a ON br.apparatus_id = a.apparatus_id
            WHERE br.status IN ('released','returned') ORDER BY t.date_borrowed DESC");
?>
<h2>Transactions / Releases</h2>

<h3>Approved - Ready for Release</h3>
<table class="table">
<thead><tr><th>ID</th><th>Student</th><th>Apparatus</th><th>Qty</th><th>Needed</th><th>Action</th></tr></thead>
<tbody>
<?php while($r = mysqli_fetch_assoc($pending)): ?>
<tr>
    <td><?php echo $r['request_id']; ?></td>
    <td><?php echo htmlspecialchars($r['student']); ?></td>
    <td><?php echo htmlspecialchars($r['apparatus']); ?></td>
    <td><?php echo $r['quantity'];?></td>
    <td><?php echo $r['date_needed'];?></td>
    <td><a href="transactions.php?release=<?php echo $r['request_id']; ?>" onclick="return confirm('Release?')">Release</a></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<h3>Released / Returned</h3>
<table class="table">
<thead><tr><th>Req ID</th><th>Student</th><th>Apparatus</th><th>Borrowed</th><th>Returned</th><th>Action</th></tr></thead>
<tbody>
<?php while($r = mysqli_fetch_assoc($released)): ?>
<tr>
    <td><?php echo $r['request_id'];?></td>
    <td><?php echo htmlspecialchars($r['student']);?></td>
    <td><?php echo htmlspecialchars($r['apparatus']);?></td>
    <td><?php echo $r['date_borrowed'];?></td>
    <td><?php echo $r['date_returned'] ?? '-';?></td>
    <td>
        <?php if ($r['status'] === 'released'): ?>
            <a href="transactions.php?return=<?php echo $r['request_id']; ?>" onclick="return confirm('Mark returned?')">Mark Returned</a>
        <?php else: ?>
            -
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
