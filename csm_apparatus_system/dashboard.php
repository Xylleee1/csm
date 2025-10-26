<?php
require_once __DIR__ . '/includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$role = $_SESSION['role'] ?? 'guest';
$full_name = htmlspecialchars($_SESSION['full_name'] ?? 'User');
?>

<h1>Welcome, <?= $full_name; ?></h1>
<p>Role: <?= htmlspecialchars(ucfirst($role)); ?></p>

<section class="cards">
    <!-- INVENTORY CARD -->
    <div class="card">
        <h3>Inventory</h3>
        <?php if ($role === 'student'): ?>
            <p><a href="manage_inventory.php">View Apparatus</a></p>
        <?php elseif ($role === 'faculty'): ?>
            <p><a href="manage_inventory.php">View Apparatus</a></p>
        <?php else: ?>
            <p><a href="manage_inventory.php">Manage Apparatus</a></p>
        <?php endif; ?>
    </div>

    <!-- REQUESTS CARD -->
    <div class="card">
        <h3>Requests</h3>
        <?php if ($role === 'student'): ?>
            <p><a href="borrow_request.php">Make Borrow Request</a></p>
        <?php elseif ($role === 'faculty'): ?>
            <p><a href="view_requests.php">Approve Requests</a></p>
        <?php else: ?>
            <p><a href="view_requests.php">View All Requests</a></p>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
