<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/header.php';

// --- ROLE CHECK --- //
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];

// --- DELETE apparatus (Admins only) --- //
if ($role === 'admin' && isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM apparatus WHERE apparatus_id = $id");
    header("Location: manage_inventory.php");
    exit;
}

// --- SEARCH & FILTER --- //
$search = $_GET['search'] ?? '';
$filter_category = $_GET['filter_category'] ?? '';
$filter_status = $_GET['filter_status'] ?? '';

$query = "SELECT apparatus_id, name, category, quantity, description, status FROM apparatus WHERE 1=1";

// Students can only see available items
if ($role === 'student') {
    $query .= " AND status = 'Available'";
}

if (!empty($search)) {
    $query .= " AND name LIKE '%" . $conn->real_escape_string($search) . "%'";
}
if (!empty($filter_category)) {
    $query .= " AND category = '" . $conn->real_escape_string($filter_category) . "'";
}
if (!empty($filter_status) && $role !== 'student') {
    $query .= " AND status = '" . $conn->real_escape_string($filter_status) . "'";
}

$result = $conn->query($query);
?>

<div class="container mt-5">
    <div class="card shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-primary mb-0">
                <i class="bi bi-box-seam"></i>
                <?= $role === 'student' ? 'Available Apparatus' : 'Manage Inventory' ?>
            </h3>

            <?php if ($role === 'admin'): ?>
                <a href="manage_inventory_add.php" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Add New Apparatus
                </a>
            <?php endif; ?>
        </div>

        <!-- Filter + Search -->
        <form id="filterForm" method="GET" class="d-flex flex-wrap align-items-center gap-2 mb-4">
            <input type="text" name="search" id="searchInput" class="form-control w-auto"
                   placeholder="Search apparatus..." value="<?= htmlspecialchars($search); ?>">

            <select name="filter_category" id="filterCategory" class="form-select w-auto">
                <option value="">All Categories</option>
                <option value="Glassware" <?= ($filter_category == 'Glassware') ? 'selected' : ''; ?>>Glassware</option>
                <option value="Equipment" <?= ($filter_category == 'Equipment') ? 'selected' : ''; ?>>Equipment</option>
                <option value="Reagent" <?= ($filter_category == 'Reagent') ? 'selected' : ''; ?>>Reagent</option>
                <option value="Flask" <?= ($filter_category == 'Flask') ? 'selected' : ''; ?>>Flask</option>
            </select>

            <?php if ($role !== 'student'): ?>
                <select name="filter_status" id="filterStatus" class="form-select w-auto">
                    <option value="">All Status</option>
                    <option value="Available" <?= ($filter_status == 'Available') ? 'selected' : ''; ?>>Available</option>
                    <option value="Borrowed" <?= ($filter_status == 'Borrowed') ? 'selected' : ''; ?>>Borrowed</option>
                </select>
            <?php endif; ?>

            <a href="manage_inventory.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-clockwise"></i> Reset
            </a>
        </form>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle" id="inventoryTable">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Description</th>
                        <th>Status</th>
                        <?php if ($role === 'admin'): ?>
                            <th width="150">Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['apparatus_id'] ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['category']) ?></td>
                                <td><?= htmlspecialchars($row['quantity']) ?></td>
                                <td><?= htmlspecialchars($row['description']) ?></td>
                                <td>
                                    <span class="badge <?= strtolower($row['status']) === 'available' ? 'bg-success' : 'bg-danger'; ?>">
                                        <?= htmlspecialchars(ucfirst($row['status'])); ?>
                                    </span>
                                </td>

                                <?php if ($role === 'admin'): ?>
                                    <td>
                                        <div class="d-inline-flex align-items-center gap-2">
                                            <a href="manage_inventory_edit.php?id=<?= $row['apparatus_id'] ?>" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>
                                            <a href="manage_inventory.php?delete=<?= $row['apparatus_id'] ?>"
                                               onclick="return confirm('Are you sure you want to delete this item?');"
                                               class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i> Delete
                                            </a>
                                        </div>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?= $role === 'admin' ? '7' : '6' ?>" class="text-muted py-3 text-center">
                                No apparatus found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('#searchInput, #filterCategory, #filterStatus').forEach(input => {
    input.addEventListener('input', () => {
        clearTimeout(window.typingTimer);
        window.typingTimer = setTimeout(() => {
            document.getElementById('filterForm').submit();
        }, 400);
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
