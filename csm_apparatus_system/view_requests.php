<?php
// view_requests.php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'faculty') {
    echo "<p>Access denied.</p>";
    require_once __DIR__ . '/includes/footer.php';
    exit();
}

/* Approve / Reject */
if (isset($_GET['action'], $_GET['id'])) {
    $action = $_GET['action'];
    $id = intval($_GET['id']);
    if ($action === 'approve') {
        $stmt = mysqli_prepare($conn, "UPDATE borrow_requests SET status = 'approved' WHERE request_id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
    } elseif ($action === 'reject') {
        $stmt = mysqli_prepare($conn, "UPDATE borrow_requests SET status = 'rejected' WHERE request_id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
    }
    header('Location: view_requests.php');
    exit();
}

/* Show requests addressed to this faculty */
$fid = $_SESSION['user_id'];
$res = mysqli_query($conn, "SELECT br.*, u.full_name AS student_name, a.name AS apparatus_name
    FROM borrow_requests br
    LEFT JOIN users u ON br.student_id = u.user_id
    LEFT JOIN apparatus a ON br.apparatus_id = a.apparatus_id
    WHERE br.faculty_id = $fid ORDER BY br.date_requested DESC");

?>
<h2>Requests for Approval</h2>
<table class="table">
    <thead><tr><th>ID</th><th>Student</th><th>Apparatus</th><th>Qty</th><th>Date Needed</th><th>Time</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
    <?php while($r = mysqli_fetch_assoc($res)): ?>
        <tr>
            <td><?php echo $r['request_id']; ?></td>
            <td><?php echo htmlspecialchars($r['student_name']); ?></td>
            <td><?php echo htmlspecialchars($r['apparatus_name']); ?></td>
            <td><?php echo $r['quantity']; ?></td>
            <td><?php echo $r['date_needed']; ?></td>
            <td><?php echo htmlspecialchars($r['time_from'])." - ".htmlspecialchars($r['time_to']); ?></td>
            <td><?php echo $r['status']; ?></td>
            <td>
                <?php if($r['status'] === 'pending'): ?>
                    <a href="view_requests.php?action=approve&id=<?php echo $r['request_id']; ?>">Approve</a> |
                    <a href="view_requests.php?action=reject&id=<?php echo $r['request_id']; ?>">Reject</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
